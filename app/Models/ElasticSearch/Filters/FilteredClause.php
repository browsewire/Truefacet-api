<?php

namespace App\Models\ElasticSearch\Filters;

use App\Models\ElasticSearch\Query;
use InvalidArgumentException;

/**
 * Class FilteredClause
 *
 * Creates a block for an ElasticSearch filter clause. Differs from a Filtered Query in that this is higher in the
 * object hierarchy, and generally is of the form, `filtered->filter->$filterName`, whereas a Filtered Query is
 * essentially a "query" wrapped inside a "filtered", such as `filtered->query->$normalQueryStuff`
 *
 *      Filtered clause:    { "filtered": { "filtered": $otherStuff } }
 *      Filtered query:     { "filtered": { "query": $queryStuff} }
 */
class FilteredClause extends Query
{
    /**
     * FilterBlock constructor.
     *
     * @param bool $matchAll    Whether this filtered block should match all documents (ie, adds a 'match_all' query)
     * @param int $boostValue  If set, all matches by this filter will have a score of $boostValue. By default, this is
     *                          null, and the JSON will output: "match_all":{}. Default: null
     *
     */
    public function __construct($matchAll = true, $boostValue=null){
        if($matchAll){
            $this->setMatchAll($boostValue);
        }

        return $this->filtered();
    }

    public function getRoot()
    {
        return $this->filtered();
    }

    /**
     * Adds a 'match_all" query to this FilteredClause
     *
     * @param float $boostValue If set, all matches by this filter will have a score of $boostValue. By default, this is
     *                          null, and the JSON will output: "match_all":{}. Default: null
     */
    public function setMatchAll($boostValue=null){
        // Typehinting
        if($boostValue){
            if(!is_float($boostValue)) {
                throw new InvalidArgumentException("The boost value should be a float");
            }
            else{
                $boostValue = floatval($boostValue);
            }
        }

        $content = new Query();
        if(!is_null($boostValue)){
            $content->boost = $boostValue;
        }

        $this->getRoot()->query()->bool()->must(
            [
                "match_all" => $content
            ]
        );
    }

    /**
     * Adds a sub-query type to $this->filtered->filter
     *
     * @param $query
     */
    public function addFilter($query){
        return $this->getRoot()->filter($query);
    }
}