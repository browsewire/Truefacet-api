<?php

namespace App\Models\ElasticSearch\Queries;
use InvalidArgumentException;

/**
 * Class MultiMatchQuery
 *
 * An extension of `match` query. While its own type of ElasticSearch query with its own properties and distinct complex
 * schemas, this will be default be equivalent to an array of 'match' queries. In fact, that is how the ES server
 * will execute this query as.
 *
 */
class MultiMatchQuery extends MatchQuery
{
    const TYPE_BEST_FIELDS = 'best_fields';
    const TYPE_MOST_FIELDS = 'most_fields';
    const TYPE_CROSS_FIELDS = 'cross_fields';

    /**
     * MultiMatchQuery constructor.
     *
     * @param array $fieldNames     Field names to search on. Default: ["_all"]
     * @param string $fieldValue    Field value to search for. Default: null
     */
    public function __construct($fieldNames = ["_all"], $fieldValue = null){
        // Workaround hack to completely override parent
        parent::__construct();
        unset($this->match);

        $this->multi_match();

        $this->setFieldNames($fieldNames);
        parent::setFieldValue($fieldValue);

        return $this->getRoot();
    }

    /**
     * @inheritdoc
     *
     * @return $this $this->multi_match()
     */
    public function getRoot(){
        return $this->multi_match();
    }

    /**
     * Field names to search on
     *
     * @return $this
     */
    public function getFieldNames(){
        return $this->getRoot()->fields;
    }

    /**
     * Field names to search on
     *
     * @param array $fieldNames Array of strings, with each string representing a field name
     *
     * @return $this
     */
    public function setFieldNames(array $fieldNames){
        $this->getRoot()->fields = $fieldNames;

        return $this;
    }

    /**
     * Sets multi_match type property
     *
     * @param string $type See self::TYPE* for valid values
     *
     * @return $this
     */
    public function setType($type){
        if(!self::isValidType($type)){
            throw new InvalidArgumentException("Type of '$type' is not a valid ElasticSearch multi_match type");
        }

        $this->getRoot()->type = $type;

        return $this;
    }

    /**
     * Sets minimum_should_match. Note that the string is not validated
     *
     * @param string $value
     * @return $this
     */
    public function setMinimumShouldMatch(string $value){
        $this->getRoot()->minimum_should_match = $value;

        return $this;
    }

    /**
     * Get minimum_should_match value
     *
     * @return string
     */
    public function getMinimumShouldMatch(){
        return $this->getRoot()->minimum_should_match;
    }

    /**
     * @inheritdoc
     */
    public static function isValidType($type){
        return ($type === parent::TYPE_MATCH_PHRASE || $type === parent::TYPE_MATCH_PHRASE_PREFIX ||
            $type === self::TYPE_BEST_FIELDS ||
            $type === self::TYPE_CROSS_FIELDS ||
            $type === self::TYPE_MOST_FIELDS);
    }
}