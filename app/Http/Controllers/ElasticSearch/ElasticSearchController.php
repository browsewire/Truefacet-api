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
    protected $entityType;

    /**
     * The _type used for ElasticSearch. eg, 'product'
     *
     * @return string
     */
    public function getEntityType(){
        return $this->entityType;
    }
}
