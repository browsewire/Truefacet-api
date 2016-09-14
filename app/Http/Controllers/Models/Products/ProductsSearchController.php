<?php namespace App\Http\Controllers\Models\Products;

use App\Http\Controllers\ElasticSearch\ElasticSearchController;
use App\Models\CatalogCategoryEntity;
use App\Models\EavAttribute;
use App\Models\ElasticSearch\Query;
use Elasticsearch;
use Illuminate\Http\Request;
use stdClass;

class ProductsSearchController extends ElasticSearchController {
    protected $entityType = 'product';

    /**
     * Calls Elasticsearch with a /_search query
     *
     * Input expected is a `categoryId`, and an arbitrary number of key/value pairs where "key" is an attribute
     *
     * @param Request $request
     * @return array
     */
    public function search(Request $request){
        $this->validate($request, [
            'categoryId' => 'required|integer',
        ]);

        $categoryId = $request->input('categoryId');
        $inputs = $request->except('categoryId');

        $storeIds = CatalogCategoryEntity::getStoreIds($categoryId);

        $builder = new Query();
        $builder->setIndexAlias();
        $builder->setType($this->getEntityType());
        $builder->setCommonFilters($storeIds);
        $builder->addMustFilter("categories", [$categoryId]);

        if($inputs){
            $builder->setAttributeFilters($inputs);
        }

        $builder->body()->query()->filtered()->query()->bool()->must(
            [
                "match_all" => new stdClass()
            ]
        );
        $builder->body()->query()->filtered()->filter()->bool()->_cache(true);
        $builder->body()->fields(["_source"]);
        $builder->body()->track_scores(true);
        $builder->body()->sort(
            [
                "_score" => "desc",
                "id" => [
                    "order" => "desc",
                    "missing" => "_last",
                    "ignore_unmapped" => true
                ]
            ]
        );
        $builder->body()->from(0);
        $builder->body()->size(60);


        $esClient = Elasticsearch::connection(Elasticsearch::getDefaultConnection());
        $results = $esClient->search($builder);

        return [
            'data' => $results
        ];
    }

}