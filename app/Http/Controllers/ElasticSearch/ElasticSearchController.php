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
     * Default result to start from for ES results
     */
    const ES_PAGING_DEFAULT_FROM = 0;

    /**
     * Valid input values to set order of search results. Defaults to position
     */
    const ORDER_BY_NEW_ARRIVAL = 'newarrival';
    const ORDER_BY_PRICE_ASC = 'pricelowtohigh';
    const ORDER_BY_PRICE_DESC = 'pricehightolow';
    const ORDER_BY_POSITION = 'position';

    /**
     * Request parameter names
     */
    // Not an actual input param key. Used mainly to get result of parsed input array
    const PARAM_NAME_ATTRIBUTES = 'attributes';
    // CatalogCategoryEntity's id, mainly for products
    const PARAM_NAME_CATEGORY_ID = 'categoryId';
    // Whatever might've been typed in the search box. aka, an ElasticSearch 'match' query
    const PARAM_NAME_TEXT_SEARCH = 'q';
    // How to order search results. Note that by default, results are ordered by ID, descending
    const PARAM_NAME_ORDER = 'order';

    const EXPIRATION_TIME_RESULTS = 3600;

    protected $entityType;

    protected $attributes = null;

    protected $categoryIds = null;
    protected $orderBy = null;
    protected $searchValue = null;
    protected $pagingFrom = null;

    protected $hasOrderParam = false;

    public function __construct()
    {
        parent::__construct();

        /** @var Request $request */
        $request = RequestInput::getFacadeRoot();
        
        $this->validateForJson($request, [
            self::PARAM_NAME_CATEGORY_ID => 'arrayOfIntsOrInt|required_without:'.self::PARAM_NAME_TEXT_SEARCH,
            self::PARAM_NAME_ORDER => 'in:'.self::ORDER_BY_NEW_ARRIVAL.','.self::ORDER_BY_PRICE_ASC.','.self::ORDER_BY_PRICE_DESC.','.self::ORDER_BY_POSITION,
            self::PARAM_NAME_TEXT_SEARCH => 'string|min:2|required_without:'.self::PARAM_NAME_CATEGORY_ID,
        ]);

        // Normalize the categoryId value into array, as the input can be either a single integer, or an array of ints.
        $categoryIds = $request->input(self::PARAM_NAME_CATEGORY_ID);
        if(!is_null($categoryIds) && !is_array($categoryIds)){
            $categoryIds = [$categoryIds];
        }
        $this->categoryIds = $categoryIds;
        unset($categoryIds);

        // Set the correct page to page FROM for ES results
        $esPageNumber = (!is_null($this->pageNumber)) ? $this->pageNumber : 1;
        $this->pagingFrom = $this->pagingSize * ($esPageNumber - 1);

        $this->searchValue = $request->input(self::PARAM_NAME_TEXT_SEARCH);
        $this->orderBy = $request->has(self::PARAM_NAME_ORDER) ? $request->input(self::PARAM_NAME_ORDER) : self::ORDER_BY_POSITION;
        $this->hasOrderParam = $request->has(self::PARAM_NAME_ORDER);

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
}
