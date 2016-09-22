<?php

namespace App\Http\Controllers\ElasticSearch;

use App;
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
     * Request parameter names
     */
    const PARAM_NAME_CATEGORY_ID = 'categoryId';
    const PARAM_NAME_ATTRIBUTES = 'attributes';
    const PARAM_NAME_SIZE = 'size';
    const PARAM_NAME_FROM = 'from';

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
            self::PARAM_NAME_CATEGORY_ID => $request->input('categoryId'),
            self::PARAM_NAME_ATTRIBUTES => $request->except(['categoryId', 'size', 'from']),
            self::PARAM_NAME_SIZE => $request->has('size') ? $request->input('size') : self::PAGING_DEFAULT_SIZE,
            self::PARAM_NAME_FROM => $request->has('from') ? $request->input('from') : self::PAGING_DEFAULT_FROM,
        ];
    }
}
