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
            parent::PARAM_NAME_CATEGORY_ID => 'required|integer',
            parent::PARAM_NAME_SIZE => 'integer',
            parent::PARAM_NAME_FROM => 'integer',
            parent::PARAM_NAME_ORDER => 'in:'.parent::ORDER_BY_NEW_ARRIVAL.','.parent::ORDER_BY_PRICE_ASC.','.parent::ORDER_BY_PRICE_DESC
        ]);

        $inputs = $this->parseSearchInputs($request);
        $categoryId = $inputs[parent::PARAM_NAME_CATEGORY_ID];
        $attributes = $inputs[parent::PARAM_NAME_ATTRIBUTES];
        $from = $inputs[parent::PARAM_NAME_FROM];
        $size = $inputs[parent::PARAM_NAME_SIZE];

        // Construct the ES Query Builder, as well as helper service
        //
        // Note here that the MagentoTranslator service is constructed with the actual $builder instance. All of the
        // service's functions that modify the builder will modify it directly (ie, by reference). They'll return
        // the modified $builder, so you can do `$builder = $translator->modifyIt()`, but it's not necessary
        $builder = new Query();
        $magentoTranslator = App::make('App\Services\MagentoTranslator', [$builder]);

        // Get Store IDs to filter by
        $storeIds = $magentoTranslator->getStoreIds($categoryId);

        // Get all relevant categories. For example, if we get a category with sub-categories, the ES query should
        // create a filter that includes ALL categories, not just the parent
        $categoriesToFilter = $magentoTranslator->getChildCategoryIds($categoryId);
        if($categoriesToFilter){
            array_push($categoriesToFilter, $categoryId);
        }
        else{
            $categoriesToFilter = [$categoryId];
        }
        // Note here that all categories are added as SHOULD (aka, OR) filters
        foreach($categoriesToFilter as $categoryId){
            $builder->addShouldFilter(new Term("categories", $categoryId));
        }

        // Set common search values, such as index name, type, store id, etc
        $builder = $magentoTranslator->setCommonFilters($storeIds);
        $builder->setSearchIndex(MagentoTranslator::INDEX_ALIAS);
        $builder->setType($this->getEntityType());

        if($attributes){
            $searchArray = $magentoTranslator->buildSearchArray($attributes, $storeIds);
            $builder = $magentoTranslator->setAttributeFilters($searchArray);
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