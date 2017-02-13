<?php

namespace App\Models\ElasticSearch;

use InvalidArgumentException;
use PHPFluent\ElasticQueryBuilder\Query as PHPFluentQuery;

/**
 * Class Query
 *
 * Convenience functions to build ElasticSearch queries. Based on ElasticSearch 1.7
 */
class Query extends PHPFluentQuery
{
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
     * Returns the root of this query type. This is meant to be overriden by each child. For example, a 'filtered query'
     * will return a root of { "filtered" : {} }
     *
     * Override this
     *
     * @return mixed
     */
    protected function getRoot(){
        return $this;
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
     * Set all results to have a specific minimum score
     *
     * @param float $score
     * @return $this
     */
    public function setMinScore($score){
        $this->min_score($score);

        return $this;
    }

    /**
     * Creates a range query fragment. This is static as the range query is meant to be tacked onto somewhere else, like
     * a boolean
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
            throw new InvalidArgumentException("Should have at least one parameter non-null");
        }

        $query = new Query();

        if(!is_null($gte)){
            $query->range()->$fieldName()->gte($gte);
        }

        if(!is_null($gt)){
            $query->range()->$fieldName()->gt($gt);
        }

        if(!is_null($lte)){
            $query->range()->$fieldName()->lte($lte);
        }

        if(!is_null($lt)){
            $query->range()->$fieldName()->lt($lt);
        }

        return $query;
    }
}