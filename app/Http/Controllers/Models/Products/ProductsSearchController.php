<?php namespace App\Http\Controllers\Models\Products;

use App;
use App\Http\Controllers\ElasticSearch\ElasticSearchController;
use App\Models\ElasticSearch\Queries\BoolQuery;
use App\Models\ElasticSearch\Query;
use App\Models\Traits\Cacheable;
use App\Services\MagentoTranslator;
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

        $builder = null;
        $results = self::getFromCacheOrSet($inputHash, function() use ($request, &$builder){
            $categoryIds = $this->categoryIds;
            $attributes = $this->attributes;
            $searchValue = $this->searchValue;

            // Construct the ES Query Builder, as well as helper service
            $builder = new Query();

            /** @var MagentoTranslator $magentoTranslator */
            $magentoTranslator = App::make('App\Services\MagentoTranslator', [$builder]);

            // Store IDs
            $storeIds = $magentoTranslator->getStoreIds();

            // Common search values for Products
            $builder->setSearchIndex($magentoTranslator->getIndexAlias());
            $builder->setType($this->getEntityType());

            // Filters
            $boolQuery = new BoolQuery(true);
            $boolQuery = $magentoTranslator->buildCommonFilters($boolQuery, $storeIds);

            if($categoryIds){
                $boolQuery = $magentoTranslator->buildCategoryFilters($boolQuery, $categoryIds);
            }

            if($attributes){
                $boolQuery = $magentoTranslator->buildAttributeFilters($boolQuery, $attributes, $storeIds);
            }

            if($searchValue){
                $searchValue = $magentoTranslator->buildMultiMatchQuery($searchValue);
            }

            $builder = $magentoTranslator->setCustomSearchVals($boolQuery, $searchValue);

            // Product-specific values
            $builder->body()->fields(["_source"]);
            $builder->body()->track_scores(true);
            $builder->body()->sort( $magentoTranslator->buildSearchSortOrder($this->orderBy) );
            $builder->body()->from($this->pagingFrom);
            $builder->body()->size($this->pagingSize);

            $esClient = Elasticsearch::connection(Elasticsearch::getDefaultConnection());
            return $esClient->search($builder);
        }, self::EXPIRATION_TIME_RESULTS);

        // In debug mode, the query string is outputted in the response
        $responseData = [
            'data' => $results
        ];
        if(filter_var(getenv('APP_DEBUG'), FILTER_VALIDATE_BOOLEAN)){
            // In debug mode, print out the query string
            // If value of query is empty string, it means the result was cached. Need to clear cache
            $responseData['query'] = (string) $builder;
        }

        if($callback = $this->callback){
            return (new JsonResponse($responseData))->setCallback($callback);
        }
        else{
            return (new JsonResponse($responseData));
        }
    }

}