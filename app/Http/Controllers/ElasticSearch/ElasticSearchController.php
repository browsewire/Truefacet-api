<?php

namespace App\Http\Controllers\ElasticSearch;

use App;
use App\Models\ElasticSearch\Query;
use Elasticsearch;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

/**
 * Handles generic search queries
 *
 *
 **/
abstract class ElasticSearchController extends Controller
{
    /**
     * Default results per page for ES results
     */
    const PAGING_DEFAULT_SIZE = 60;
    /**
     * Default result to start from for ES results
     */
    const PAGING_DEFAULT_FROM = 0;

    /**
     * Valid input values to set order of search results
     */
    const ORDER_BY_NEW_ARRIVAL = 'newarrival';
    const ORDER_BY_PRICE_ASC = 'pricelowtohigh';
    const ORDER_BY_PRICE_DESC = 'pricehightolow';

    /**
     * Request parameter names
     */
    // Not an actual input param key. Used mainly to get result of parsed input array
    const PARAM_NAME_ATTRIBUTES = 'attributes';
    // CatalogCategoryEntity's id, mainly for products
    const PARAM_NAME_CATEGORY_ID = 'categoryId';
    // Page number for paged ES results
    const PARAM_NAME_FROM = 'p';
    // Whatever might've been typed in the search box. aka, an ElasticSearch 'match' query
    const PARAM_NAME_TEXT_SEARCH = 'q';
    // How to order search results. Note that by default, results are ordered by ID, descending
    const PARAM_NAME_ORDER = 'order';
    // Number of search results per page
    const PARAM_NAME_SIZE = 'count';

    protected $entityType;

    /**
     * The _type used for ElasticSearch. eg, 'product'
     *
     * @return string
     */
    public function getEntityType(){
        return $this->entityType;
    }

    /**
     * Parses request parameters into associative array
     *
     * @param Request $request
     * @return array
     */
    public function parseSearchInputs(Request $request){
        return [
            self::PARAM_NAME_ATTRIBUTES => $request->except([
                self::PARAM_NAME_CATEGORY_ID,
                self::PARAM_NAME_FROM,
                self::PARAM_NAME_TEXT_SEARCH,
                self::PARAM_NAME_ORDER,
                self::PARAM_NAME_SIZE,
            ]),
            self::PARAM_NAME_CATEGORY_ID => $request->input(self::PARAM_NAME_CATEGORY_ID),
            self::PARAM_NAME_FROM => $request->has(self::PARAM_NAME_FROM) ? $request->input(self::PARAM_NAME_FROM) : self::PAGING_DEFAULT_FROM,
            self::PARAM_NAME_TEXT_SEARCH => $request->input(self::PARAM_NAME_TEXT_SEARCH),
            self::PARAM_NAME_SIZE => $request->has(self::PARAM_NAME_SIZE) ? $request->input(self::PARAM_NAME_SIZE) : self::PAGING_DEFAULT_SIZE,
        ];
    }

    /**
     * Builds sorting array. The return value can be set directly into a Query block. For example:
     *      $query = new Query();
     *      $query->body()->$sort($returnValue);
     *
     * @param Request $request
     * @return array
     */
    public function getSearchSortOrder(Request $request){
        $sortArray = [
            "_score" => "desc",
        ];

        $orderBy = $request->has(self::PARAM_NAME_ORDER) ? $request->input(self::PARAM_NAME_ORDER) : null;
        if(!is_null($orderBy)){
            switch ($orderBy){
                case self::ORDER_BY_PRICE_DESC:
                    $sortArray['price'] = [
                        "order" => "desc",
                        "missing" => "_last",
                        "ignore_unmapped" => true
                    ];
                    break;
                case self::ORDER_BY_PRICE_ASC:
                    $sortArray['price'] = [
                        "order" => "asc",
                        "missing" => "_last",
                        "ignore_unmapped" => true
                    ];
                    break;
                // Intentional fall-through, as the default is always to order new arrivals by desc order
                case self::ORDER_BY_NEW_ARRIVAL:
                default:
                    // 'id' is the integer form of 'entity_id'
                    $sortArray['id'] = [
                        "order" => "desc",
                        "missing" => "_last",
                        "ignore_unmapped" => true
                    ];
            }
        }

        return $sortArray;
    }
}
