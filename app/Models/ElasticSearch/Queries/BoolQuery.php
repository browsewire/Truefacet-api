<?php

namespace App\Models\ElasticSearch\Queries;

use App\Models\ElasticSearch\Query;
use InvalidArgumentException;

/**
 * Class Query
 *
 * Creates a block for a bool query
 */
class BoolQuery extends Query
{
    const BOOLTYPE_MUST                  = 'must';
    const BOOLTYPE_MUST_NOT              = 'must_not';
    const BOOLTYPE_SHOULD                = 'should';

    /**
     * BoolQuery constructor.
     *
     * @param bool|null $shouldCache    Whether the results of the bool query should be cached. If null, the _cache will
     *                                  not be set. This is used for bool queries, where a _cache property isn't
     *                                  supported
     */
    public function __construct($shouldCache=null){
        if(is_bool($shouldCache)){
            $this->getRoot()->_cache = $shouldCache;
        }

        return $this->getRoot();
    }

    public function getRoot()
    {
        return $this->bool();
    }

    /**
     * Adds multiple bool clauses at once
     *
     * @param $type
     * @param $clauses
     * @param bool $replace
     *
     * @return Query
     *
     * @see BoolQuery::addSingleClause()
     */
    public function addMultipleClauses($type, $clauses, $replace=false){
        foreach ($clauses as $clause){
            $this->addSingleClause($type, $clause, $replace);
        }

        return $this->getRoot()->$type();
    }

    /**
     * Adds/Appends a MUST filter to search fields (AND)
     *
     * This is added as bool->$type([ $newContent ])
     *
     * @param mixed $newContent Should be something that can be JSON-encoded to a "key":"value" form. Note that this is
     *                          not enforced here. Your query will just fail to parse by the ElasticSearch server
     * @param string $type      Valid boolean type. See Query::BOOLTYPE_*
     * @param bool $replace     Set to true to replace any existing filters
     *
     * @return Query
     */
    public function addSingleClause($type, $newContent, $replace=false){
        if(!self::isValidType($type)){
            throw new InvalidArgumentException("$type is not a valid filter type");
        }

        $existingContent = $this->getRoot()->$type();
        // See if existing object is empty
        if(is_object($existingContent)){
            $existingIsEmpty = count(get_object_vars($existingContent)) <= 0;
        }
        else if(is_array($existingContent)){
            $existingIsEmpty = count($existingContent) <= 0;
        }
        else{
            $existingIsEmpty = true;
        }

        // Append or replace/set
        if(!$replace && !$existingIsEmpty){
            if((array) $existingContent === $existingContent){
                // if existing content is an array, append
                array_push($existingContent, $newContent);
            }
            else{
                // If existing content is not an array, turn it into an array
                $existingContent = [$existingContent, $newContent];
            }

            $this->getRoot()->$type($existingContent);
        }
        else {
            // if this node hasn't been set yet, set it
            if(!is_array($newContent)){
                // If $newContent is already an array, don't "cast" it into an array again. ie, prevents situations
                // such as $type([[$newContent]]) (note the double array)
                $newContent = [$newContent];
            }
            $this->getRoot()->$type($newContent);
        }

        return $this->getRoot()->$type();
    }

    /**
     * Checks whether input is a valid BoolQuery type
     *
     * @param string $type
     * @return bool
     */
    public static function isValidType($type){
        return ($type === self::BOOLTYPE_MUST || $type === self::BOOLTYPE_MUST_NOT || $type === self::BOOLTYPE_SHOULD);
    }

}