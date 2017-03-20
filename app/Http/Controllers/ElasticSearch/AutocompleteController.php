<?php namespace App\Http\Controllers\ElasticSearch;

use App;
use App\Models\ElasticSearch\Options\SortOrderOptions;
use App\Models\ElasticSearch\Queries\BoolQuery;
use App\Models\ElasticSearch\Queries\MultiMatchQuery;
use App\Models\ElasticSearch\Query;
use App\Models\ElasticSearch\Terms\Terms;
use App\Models\Traits\Cacheable;
use App\Services\ElasticSearch\AutocompleteService;
use App\Services\ElasticSearch\MagentoTranslator;
use Config;
use Elasticsearch;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use PHPFluent\ElasticQueryBuilder\Term;

class AutocompleteController extends ElasticSearchController {
    use Cacheable;

    protected $entityType = null;

    /**
     * Handles incoming autocomplete requests
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function autocomplete(Request $request){
        $inputHash = serialize($request->input());

        $responseData = self::getFromCacheOrSet($inputHash, function() use ($request){
            $autocompleteInput = $this->searchValue;
            if(!$autocompleteInput){
                return (new JsonResponse([
                    'data' => null
                ]));
            }

            // Construct the ES Query Builder, as well as helper service
            $builder = new Query();

            /** @var MagentoTranslator $magentoTranslator */
            $magentoTranslator = App::make('App\Services\ElasticSearch\MagentoTranslator');

            // Store IDs
            /** @var App\Services\Magento\MagentoLookupService $lookupService */
            $lookupService = App::make('App\Services\Magento\MagentoLookupService');
            $storeIds = $lookupService->getStoreIds();

            $builder->setSearchIndex($magentoTranslator->getIndexAlias());

            // Filters
            $prodFilter = new BoolQuery(true);
            $prodFilter = $magentoTranslator->buildCommonProductFilters($prodFilter, $storeIds);
            //
            // Add filters to search for documents of _type "product" as well as "category"
            $prodFilter->addSingleClause(BoolQuery::BOOLTYPE_MUST, new Term('_type', MagentoTranslator::DOCTYPE_PRODUCT));
            $catFilter = new BoolQuery(true);
            $catFilter->addSingleClause(BoolQuery::BOOLTYPE_MUST, new Term('_type', MagentoTranslator::DOCTYPE_CATEGORY));
            // For categories, add an additional clause to the MUST bool, to whitelist categories. See
            /** @var AutocompleteService $autocompleteService */
            $autocompleteService = App::make('App\Services\ElasticSearch\AutocompleteService');
            $catWhitelist = $autocompleteService->getCategoryWhitelist(); // @see getCategoryWhitelist for why we do this
            $catFilter->addSingleClause(BoolQuery::BOOLTYPE_MUST, new Terms('entity_id', $catWhitelist)); // Note: plural TERMS
            //
            // Now, combine the common filters and _type filters into a SHOULD boolean. Meaning we want documents of _type
            // "category" OR "product"
            $combinedFilter = new BoolQuery(true); // cached
            $combinedFilter->addSingleClause(BoolQuery::BOOLTYPE_SHOULD, $prodFilter);
            $combinedFilter->addSingleClause(BoolQuery::BOOLTYPE_SHOULD, $catFilter);

            // Multimatch query for the autocomplete input. No fuzziness parameter
            $autocompleteInput = new MultiMatchQuery(MagentoTranslator::$whiteListedAutocompleteFields, $autocompleteInput);
            $autocompleteInput->setType(MultiMatchQuery::TYPE_MATCH_PHRASE_PREFIX);

            // Combine filter and multi_match, and dump it all back into $builder
            $builder = $magentoTranslator->setCustomSearchVals($builder, $combinedFilter, $autocompleteInput);

            // Product-specific values
            //
            // Determines which fields will show up in the search results. "_source" will basically show everything
            $builder->body()->fields(['name_en','url_path_en']);
            $builder->body()->track_scores(true);
            // Clumps types together, with 'category' types first as they're the most important type of result
            $builder->body()->sort(
                $magentoTranslator->buildSearchSortOrder(
                    '_type',
                    new SortOrderOptions(SortOrderOptions::ORDER_ASC)
                )
            );
            $builder->body()->from($this->pagingFrom);
            $builder->body()->size($this->pagingSize);

            /*
             * Return number of each _type found for requester
             "aggs": {
                    "count_by_type": {
                        "terms": {
                            "field": "_type"
                        }
                    }
                }
             */
            $builder->body()->aggs()->count_by_type()->terms()->field("_type");

            $esClient = Elasticsearch::connection(); // Gets default connection when no value passed
            $results =  $esClient->search($builder);

            // In debug mode, the query string is outputted in the response
            $responseData = [
                'data' => $results
            ];
            if(Config::get('app.debug')){
                // In debug mode, print out the query string
                // If value of query is empty string, it means the result was cached. Need to clear cache
                $responseData['query'] = (string) $builder;
            }

            return $responseData;
        }, self::EXPIRATION_TIME_RESULTS);

        if($callback = $this->callback){
            return (new JsonResponse($responseData))->setCallback($callback);
        }
        else{
            return (new JsonResponse($responseData));
        }
    }

}