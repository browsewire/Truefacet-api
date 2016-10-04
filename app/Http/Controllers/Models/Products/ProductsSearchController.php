<?php namespace App\Http\Controllers\Models\Products;

use App;
use App\Http\Controllers\ElasticSearch\ElasticSearchController;
use App\Models\ElasticSearch\Filters\FilteredClause;
use App\Models\ElasticSearch\Queries\BoolQuery;
use App\Models\ElasticSearch\Query;
use App\Services\MagentoTranslator;
use Elasticsearch;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductsSearchController extends ElasticSearchController {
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
        $this->validateForJson($request, [
            parent::PARAM_NAME_CATEGORY_ID => 'arrayOfIntsOrInt|required_without:'.parent::PARAM_NAME_TEXT_SEARCH,
            parent::PARAM_NAME_FROM => 'integer',
            parent::PARAM_NAME_ORDER => 'in:'.parent::ORDER_BY_NEW_ARRIVAL.','.parent::ORDER_BY_PRICE_ASC.','.parent::ORDER_BY_PRICE_DESC,
            parent::PARAM_NAME_SIZE => 'integer',
            parent::PARAM_NAME_TEXT_SEARCH => 'string|min:2|required_without:'.parent::PARAM_NAME_CATEGORY_ID,

        ]);

        $inputs = $this->parseSearchInputs($request);
        $categoryIds = $inputs[parent::PARAM_NAME_CATEGORY_ID];
        $attributes = $inputs[parent::PARAM_NAME_ATTRIBUTES];
        $searchValue = $inputs[parent::PARAM_NAME_TEXT_SEARCH];
        $from = $inputs[parent::PARAM_NAME_FROM];
        $size = $inputs[parent::PARAM_NAME_SIZE];

        // Normalize the categoryId value into array, as the input can be either a single integer, or an array of ints.
        if(!is_null($categoryIds) && !is_array($categoryIds)){
            $categoryIds = [$categoryIds];
        }

        // Construct the ES Query Builder, as well as helper service
        $builder = new Query();
        /** @var MagentoTranslator $magentoTranslator */
        $magentoTranslator = App::make('App\Services\MagentoTranslator', [$builder]);

        // Store IDs
        $storeIds = $magentoTranslator->getStoreIds();

        // Common search values for Products
        $builder->setSearchIndex(MagentoTranslator::INDEX_ALIAS);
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
        $builder->body()->sort( $this->getSearchSortOrder($request) );
        $builder->body()->from($from);
        $builder->body()->size($size);

        $esClient = Elasticsearch::connection(Elasticsearch::getDefaultConnection());
        $results = $esClient->search($builder);

        return new JsonResponse([
            'data' => $results
        ]);
    }

}