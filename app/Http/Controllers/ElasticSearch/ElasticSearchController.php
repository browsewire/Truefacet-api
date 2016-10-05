<?php

namespace App\Http\Controllers\ElasticSearch;

use App;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request as RequestInput;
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
    // JSONP callback param name. Existence of input param is also used to determine if request is type JSONP
    const PARAM_NAME_JSONP_CALLBACK = 'callback';
    // CatalogCategoryEntity's id, mainly for products
    const PARAM_NAME_CATEGORY_ID = 'categoryId';
    // Page number for paged ES results
    const PARAM_NAME_PAGE_NUMBER = 'p';
    // Whatever might've been typed in the search box. aka, an ElasticSearch 'match' query
    const PARAM_NAME_TEXT_SEARCH = 'q';
    // How to order search results. Note that by default, results are ordered by ID, descending
    const PARAM_NAME_ORDER = 'order';
    // Number of search results per page
    const PARAM_NAME_SIZE = 'count';

    protected $entityType;

    protected $attributes = null;
    protected $callback = null;
    protected $categoryIds = null;
    protected $pagingFrom = null;
    protected $pagingSize = null;
    protected $searchValue = null;

    public function __construct()
    {
        /** @var Request $request */
        $request = RequestInput::getFacadeRoot();
        
        $this->validateForJson($request, [
            self::PARAM_NAME_CATEGORY_ID => 'arrayOfIntsOrInt|required_without:'.self::PARAM_NAME_TEXT_SEARCH,
            self::PARAM_NAME_PAGE_NUMBER => 'integer|min:1',
            self::PARAM_NAME_JSONP_CALLBACK => 'string',
            self::PARAM_NAME_ORDER => 'in:'.self::ORDER_BY_NEW_ARRIVAL.','.self::ORDER_BY_PRICE_ASC.','.self::ORDER_BY_PRICE_DESC,
            self::PARAM_NAME_SIZE => 'integer',
            self::PARAM_NAME_TEXT_SEARCH => 'string|min:2|required_without:'.self::PARAM_NAME_CATEGORY_ID,
        ]);

        // Normalize the categoryId value into array, as the input can be either a single integer, or an array of ints.
        $categoryIds = $request->input(self::PARAM_NAME_CATEGORY_ID);
        if(!is_null($categoryIds) && !is_array($categoryIds)){
            $categoryIds = [$categoryIds];
        }
        $this->categoryIds = $categoryIds;
        unset($categoryIds);

        // Set the correct FROM
        $this->pagingSize = $request->has(self::PARAM_NAME_SIZE) ? $request->input(self::PARAM_NAME_SIZE) : self::PAGING_DEFAULT_SIZE;
        $pageNumber = $request->has(self::PARAM_NAME_PAGE_NUMBER) ? $request->input(self::PARAM_NAME_PAGE_NUMBER) : 1;
        $this->pagingFrom = $this->pagingSize * ($pageNumber - 1);

        $this->searchValue = $request->input(self::PARAM_NAME_TEXT_SEARCH);

        $this->callback = $request->input(self::PARAM_NAME_JSONP_CALLBACK);

        $this->attributes = $request->except([
            self::PARAM_NAME_CATEGORY_ID,
            self::PARAM_NAME_PAGE_NUMBER,
            self::PARAM_NAME_JSONP_CALLBACK,
            self::PARAM_NAME_TEXT_SEARCH,
            self::PARAM_NAME_ORDER,
            self::PARAM_NAME_SIZE,
        ]);
    }

    /**
     * The _type used for ElasticSearch. eg, 'product'
     *
     * @return string
     */
    public function getEntityType(){
        return $this->entityType;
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
        $sortArray = [];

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

        return array_add($sortArray, "_score", "desc");
    }
}
