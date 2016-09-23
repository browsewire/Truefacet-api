<?php

namespace App\Models\ElasticSearch;

use PHPFluent\ElasticQueryBuilder\Term;
use PHPFluent\ElasticQueryBuilder\Query as PHPFluentQuery;
use Symfony\Component\Process\Exception\LogicException;

/**
 * Class Query
 *
 * Convenience functions to build ElasticSearch queries
 */
class Query extends PHPFluentQuery
{
    const CACHED_QUERY_DEFAULT_EXPIRATION = 86400;

    public function __call($field, $value)
    {
        $data = new self;
        if (count($value) > 0) {
            $data = $value[0];
        }

        // This logic here is overriding parent's so that we can re-set a field to a different value. Previously, a
        // field's value was immutable once set for the first time
        if (!isset($this->$field) || !empty($value)) {
            $this->$field = $data;
        }


        return $this->$field;
    }

    /**
     * Sets index name of an ElasticSearch query. This value is defaulted to MagentoTranslator::INDEX_ALIAS
     *
     * @param $indexName
     *
     * @return Query $this This query at the root
     */
    public function setSearchIndex($indexName){
        $this->index($indexName);

        return $this;
    }

    /**
     * Sets the '_type' field for an ElasticSearch query. The value here can be found as a property of a
     * specific model's controller. For example, ProductsSearchController::$entityType
     *
     * @param string $type
     *
     * @return Query $this This query at the root
     */
    public function setType($type){
        $this->type($type);

        return $this;
    }

    /**
     * Adds/Appends a MUST filter to search fields (AND)
     *
     * This is added in body->query->filtered->filter->bool->must[ "term" => [key=>value] ]
     *
     * @param mixed $newFilter  Should be valid JSON, or something that can be json_encoded properly
     * @param bool $replace     Set to true to replace any existing filters
     */
    public function addMustFilter($newFilter, $replace=false){
        $existingFilter = $this->body()->query()->filtered()->filter()->bool()->must();
        if(!$replace && ((array) $existingFilter === $existingFilter)){
            // If there's already filters, append
            array_push($existingFilter, $newFilter);
            $this->body()->query()->filtered()->filter()->bool()->must($existingFilter);
        }
        else {
            // if this node hasn't been set yet, set it
            $this->body()->query()->filtered()->filter()->bool()->must([$newFilter]);
        }
    }

    /**
     * Adds/Appends a MUST_NOT filter to search fields (NOT)
     *
     * This is added in body->query->filtered->filter->bool->must_not[ "term" => [key=>value] ]
     *
     * @param mixed $newFilter  Should be valid JSON, or something that can be json_encoded properly
     * @param bool $replace     Set to true to replace any existing filters
     */
    public function addMustNotFilter($newFilter, $replace=false){
        $existingFilter = $this->body()->query()->filtered()->filter()->bool()->must_not();
        if(!$replace && ((array) $existingFilter === $existingFilter)){
            // If there's already filters, append
            array_push($existingFilter, $newFilter);
            $this->body()->query()->filtered()->filter()->bool()->must_not($existingFilter);
        }
        else {
            // if this node hasn't been set yet, set it
            $this->body()->query()->filtered()->filter()->bool()->must_not([$newFilter]);
        }
    }

    /**
     * Adds/Appends a SHOULD filter to search fields (OR)
     *
     * This is added in body->query->filtered->filter->bool->should[ "term" => [key=>value] ]
     *
     * @param mixed $newFilter  Should be valid JSON, or something that can be json_encoded properly
     * @param bool $replace     Set to true to replace any existing filters
     */
    public function addShouldFilter($newFilter, $replace=false){
        $existingFilter = $this->body()->query()->filtered()->filter()->bool()->should();
        if(!$replace && ((array) $existingFilter === $existingFilter)){
            // If there's already filters, append
            array_push($existingFilter, $newFilter);
            $this->body()->query()->filtered()->filter()->bool()->should($existingFilter);
        }
        else {
            // if this node hasn't been set yet, set it
            $this->body()->query()->filtered()->filter()->bool()->should([$newFilter]);
        }
    }

    /**
     * Creates a range query. This is static as the range query is meant to be tacked onto somewhere else (like in a
     * filter)
     *
     * @param string $fieldName
     * @param int $gte
     * @param int $gt
     * @param int $lte
     * @param int $lt
     *
     * @return Query
     */
    public static function createRange($fieldName, $gte=null, $gt=null, $lte=null, $lt=null){
        if(is_null($gte) && is_null($gt) && is_null($lte) && is_null($lt)){
            throw new LogicException("Should have at least one parameter non-null");
        }

        $query = new Query();

        if($gte){
            $query->range()->$fieldName()->gte($gte);
        }

        if($gt){
            $query->range()->$fieldName()->gt($gt);
        }

        if($lte){
            $query->range()->$fieldName()->lte($lte);
        }

        if($lt){
            $query->range()->$fieldName()->lt($lt);
        }

        return $query;
    }
}