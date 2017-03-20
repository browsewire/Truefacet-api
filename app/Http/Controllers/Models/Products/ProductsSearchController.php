<?php namespace App\Http\Controllers\Models\Products;

use App;
use App\Http\Controllers\ElasticSearch\ElasticSearchController;
use App\Models\ElasticSearch\Queries\BoolQuery;
use App\Models\ElasticSearch\Query;
use App\Models\Traits\Cacheable;
use App\Services\ElasticSearch\MagentoTranslator;
use Config;
use Elasticsearch;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductsSearchController extends ElasticSearchController {
    use Cacheable;

    protected $entityType = 'product';

    /**
     * Calls Elasticsearch with a /_search query
     *
     * Input expected is a `categoryId`, and an arbitrary number of key/value pairs where "key" is an attribute
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function search(Request $request){
        $inputHash = serialize($request->input());

        $responseData = self::getFromCacheOrSet($inputHash, function() use ($request){
            $categoryIds = $this->categoryIds;
            $attributes = $this->attributes;
            $searchValue = $this->searchValue;

            // Construct the ES Query Builder, as well as helper service
            $builder = new Query();

            /** @var MagentoTranslator $magentoTranslator */
            $magentoTranslator = App::make('App\Services\ElasticSearch\MagentoTranslator');

            // Store IDs
            /** @var App\Services\Magento\MagentoLookupService $lookupService */
            $lookupService = App::make('App\Services\Magento\MagentoLookupService');
            $storeIds = $lookupService->getStoreIds();

            // Common search values for Products
            $builder->setSearchIndex($magentoTranslator->getIndexAlias());
            $builder->setType($this->getEntityType());

            // Filters
            $boolQuery = new BoolQuery(true);
            $boolQuery = $magentoTranslator->buildCommonProductFilters($boolQuery, $storeIds);

            if($categoryIds){
                $boolQuery = $magentoTranslator->buildCategoryFilters($boolQuery, $categoryIds);
            }

            if($attributes){
                $boolQuery = $magentoTranslator->buildAttributeFilters($boolQuery, $attributes, $storeIds);
            }

            if($searchValue){
                $searchValue = $magentoTranslator->buildMultiMatchQuery($searchValue);
            }

            // Will never use a min_score
            $builder = $magentoTranslator->setCustomSearchVals($builder, $boolQuery, $searchValue, null);

            // Product-specific values
            //
            // Determines which fields will show up in the search results. "_source" will basically show everything
            $builder->body()->fields(["_source"]);
            $builder->body()->track_scores(true);
            $builder->body()->sort(
                $magentoTranslator->buildSearchSortOrder(
                    $this->orderBy,
                    null,
                    (!is_null($this->searchValue) && !$this->hasOrderParam)
                )
            );
            $builder->body()->from($this->pagingFrom);
            $builder->body()->size($this->pagingSize);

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