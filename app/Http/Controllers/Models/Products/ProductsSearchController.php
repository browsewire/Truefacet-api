<?php namespace App\Http\Controllers\Models\Products;

use App;
use App\Http\Controllers\ElasticSearch\ElasticSearchController;
use App\Models\ElasticSearch\Query;
use App\Services\MagentoTranslator;
use Elasticsearch;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use PHPFluent\ElasticQueryBuilder\Term;
use stdClass;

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
            parent::PARAM_NAME_CATEGORY_ID => 'required|arrayOfIntsOrInt',
            parent::PARAM_NAME_SIZE => 'integer',
            parent::PARAM_NAME_FROM => 'integer',
            parent::PARAM_NAME_ORDER => 'in:'.parent::ORDER_BY_NEW_ARRIVAL.','.parent::ORDER_BY_PRICE_ASC.','.parent::ORDER_BY_PRICE_DESC
        ]);

        $inputs = $this->parseSearchInputs($request);
        $categoryIds = $inputs[parent::PARAM_NAME_CATEGORY_ID];
        $attributes = $inputs[parent::PARAM_NAME_ATTRIBUTES];
        $from = $inputs[parent::PARAM_NAME_FROM];
        $size = $inputs[parent::PARAM_NAME_SIZE];

        // Normalize the categoryId value into array, as the input can be either a single integer, or an array of ints.
        if(!is_array($categoryIds)){
            $categoryIds = [$categoryIds];
        }

        // Construct the ES Query Builder, as well as helper service
        $builder = new Query();
        $magentoTranslator = App::make('App\Services\MagentoTranslator', [$builder]);

        // Store IDs
        $storeIds = $magentoTranslator->getStoreIds();

        // Set common search values, such as index name, type, store id, etc
        $builder->setSearchIndex(MagentoTranslator::INDEX_ALIAS);
        $builder->setType($this->getEntityType());
        $builder = $magentoTranslator->setCommonFilters($storeIds);

        // Request-specific filters
        $builder = $magentoTranslator->setCategoryFilters($categoryIds);
        if($attributes){
            $builder = $magentoTranslator->setAttributeFilters($attributes, $storeIds);
        }

        // Product-specific values
        $builder->body()->query()->filtered()->query()->bool()->must(
            [
                "match_all" => new stdClass()
            ]
        );
        $builder->body()->query()->filtered()->filter()->bool()->_cache(true);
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