<?php

namespace App\Models\ElasticSearch\Queries;

use App\Models\ElasticSearch\Query;
use InvalidArgumentException;

/**
 * Class MatchQuery
 *
 * Per how ElasticSearch works, this will do a space-delimited search on all results, and all fields. For example,
 * a $matchString value of 'quick brown fox' will be similar to 'quick OR brown OR fox' in Google. Note that
 * the 'OR' boolean can be changed via the 'type' property.
 *
 * Because the default operator type is OR, this query can return unexpected results. You can set the root query
 * property of 'min_score' to only show those results with a minimum ElasticSearch score
 */
class MatchQuery extends Query
{
    const TYPE_MATCH = 'match';
    const TYPE_MATCH_PHRASE = 'phrase';
    const TYPE_MATCH_PHRASE_PREFIX = 'phrase_prefix';

    const OPERATOR_AND = 'and';
    const OPERATOR_OR = 'or';

    /**
     * MatchQuery constructor.
     *
     * @param string $fieldName     Field name to search on. Default: "_all", searches all field names
     * @param string $fieldValue    Field value to search for. Default: null
     */
    public function __construct($fieldName = "_all", $fieldValue = null){
        $this->match()->$fieldName();
        if($fieldValue){
            $this->setFieldValue($fieldValue);
        }

        return $this->match()->$fieldName();
    }

    /**
     * @inheritdoc
     *
     * @return $this $this->match()->$fieldName()
     */
    public function getRoot(){
        $fieldName = $this->getFieldName();

        return $this->match()->$fieldName();
    }

    /**
     * Field name that we are searching on
     *
     * @return string Field name that we are searching on
     */
    public final function getFieldName(){
        // Constructor ensures both fieldName and fieldValue, meaning the below should always work (unless it was
        // purposely set to break)
        $fieldName = $this->match();
        $fieldName = get_object_vars($fieldName);
        $fieldName = array_keys($fieldName);

        return $fieldName[0];
    }

    /**
     * What value this is supposed to match
     *
     * @return string Value to search for
     */
    public function getFieldValue(){
        return $this->getRoot()->query;
    }

    /**
     * What value to search for
     *
     * @param string $value
     *
     * @return $this
     */
    public function setFieldValue($value){
        $this->getRoot()->query = $value;

        return $this;
    }

    /**
     * By default, 'match' queries search via OR. For example, with a field value of 'quick brown fox', it will search
     * documents that have quick OR brown OR fox. You can set this explicitly via a 'type' prop
     *
     * @param string $operatorType See the self::OPERATOR_* constants for valid values
     *
     * @return $this
     *
     * @throws InvalidArgumentException If operator type ($operatorType) is invalid
     */
    public function setOperator($operatorType){
        if($operatorType !== self::OPERATOR_AND && $operatorType !== self::OPERATOR_OR) {
            throw new InvalidArgumentException("Operator type of '$operatorType' is not a valid ElasticSearch operator type");
        }

        $this->getRoot()->operator = $operatorType;

        return $this;
    }

    /**
     * Sets match type property. Note that when type is just "match" (ie, default), there is no "type" property needed.
     * If the property already exists, it will unset/delete it
     *
     *      e.g., {"match": { $stuffs, "type": $type} }
     *
     *
     * @param string $type See self::TYPE_MATCH* for valid values
     *
     * @return $this
     */
    public function setType($type){
        if(!self::isValidType($type)){
            throw new InvalidArgumentException("Type of '$type' is not a valid ElasticSearch match type");
        }

        // When type is "match", it's the default type, and so remove any type property if it exists
        if($type === self::TYPE_MATCH){
            unset($this->getRoot()->type);
        }
        else{
            $this->getRoot()->type = $type;
        }

        return $this;
    }

    /**
     * Checks whether input is a valid type for this query
     *
     * @param string $type
     * @return bool
     */
    public static function isValidType($type){
        return ($type === self::TYPE_MATCH || $type === self::TYPE_MATCH_PHRASE || $type === self::TYPE_MATCH_PHRASE_PREFIX);
    }

}