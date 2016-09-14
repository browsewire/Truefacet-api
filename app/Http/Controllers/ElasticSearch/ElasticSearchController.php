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

    /**
     * Builds an ElasticSearch query based on an input of a JSON string
     *
     * Example:
     *  GET /api/query?body={"query":{"filtered":{"filter":{"bool":{"must":[{"terms":{"in_stock":[0]}}]}}}}}
     *
     *
     * @param Request $request
     * @return array
     *
     * @deprecated use Model-specific search()
     */
    public function query(Request $request){
        $this->validate($request, [
            'q' => 'required|json',
        ]);

        $input = $request->only([
            'q'
        ]);

        $query = $input['q'];
        $query = json_decode($query, true);

        $esClient = Elasticsearch::connection(Elasticsearch::getDefaultConnection());
        $results = $esClient->search($query);

        return [
            'data' => $results
        ];
    }
}
