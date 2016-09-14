<?php

namespace App\Models\ElasticSearch;

use App\Models\EavAttribute;
use Exception;
use PHPFluent\ElasticQueryBuilder\Term;
use PHPFluent\ElasticQueryBuilder\Query as PHPFluentQuery;

/**
 * Class Query
 *
 * Used mainly to interface with Magento-created ElasticSearch indexes. As such, many of the functions here are rather
 * specific to how Magento and its smile-magento-elasticsearch plugin works
 */
class Query extends PHPFluentQuery
{
    const INDEX_ALIAS = 'elasticsearch_brew';

    const MAGENTO_VISIBILITY_NOT_VISIBLE    = "1";
    const MAGENTO_VISIBILITY_IN_CATALOG     = "2";
    const MAGENTO_VISIBILITY_IN_SEARCH      = "3";
    const MAGENTO_VISIBILITY_BOTH           = "4";

    const MAGENTO_PRODUCT_STATUS_1          = "1";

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
     * @param array $attributes     Associative array of attribute codes => values. This is normally the parsed array
     *                              from URL params
     * @param string $boolType      Type of Elasticsearch filter boolean.
     *                              Accepted values are: "must", "should", "must not"
     *
     * @throws Exception When $boolType is not an accepted value
     */
    public function setAttributeFilters(array $attributes, $boolType = 'must'){
        foreach ($attributes as $attribName => $attribValueArray) {
            $attribute = EavAttribute::getByCode($attribName);
            if($attribute){
                $optionValuesMap = $attribute->getAttributeValuesMap();

                foreach ($attribValueArray as $attribValue){
                    $optionId = $optionValuesMap[$attribValue];

                    // TODO jordan Log error if value isn't found in mapping. Or just return error? Or both?
                    switch ($boolType){
                        case 'must':
                            $this->addMustFilter($attribName, $optionId);
                            break;
                        case 'must_not':
                            $this->addMustNotFilter($attribName, $optionId);
                            break;
                        case 'should':
                            $this->addShouldFilter($attribName, $optionId);
                            break;
                        default:
                            throw new Exception("'$boolType' is an unsupported ElasticSearch boolean type");
                    }

                }
            }
        }
    }

    /**
     * Sets the visibility, status, and storeID. These are filters that exist and/or have static values no matter the
     * query.
     *
     * @param array $storeIds An array of one or more store IDs
     * @return Query $this This query at the root
     */
    public function setCommonFilters(array $storeIds){
        $commonFilters = [
            new Term('visibility', [self::MAGENTO_VISIBILITY_IN_CATALOG, self::MAGENTO_VISIBILITY_BOTH]),
            new Term('status', [self::MAGENTO_PRODUCT_STATUS_1]),
            new Term('store_id', $storeIds),
        ];

        $existingFilters = $this->body()->query()->filtered()->filter()->bool()->must();
        if((array) $existingFilters === $existingFilters){
            // If there's already filters, append
            $this->body()->query()->filtered()->filter()->bool()->must(array_merge($existingFilters, $commonFilters));
        }
        else{
            // if this node hasn't been set yet, set it
            $this->body()->query()->filtered()->filter()->bool()->must($commonFilters);
        }

        return $this;
    }

    /**
     * Sets index name of an ElasticSearch query. This value is defaulted to self::INDEX_ALIAS
     * @param $indexAlias
     *
     * @return Query $this This query at the root
     */
    public function setIndexAlias($indexAlias=self::INDEX_ALIAS){
        $this->index($indexAlias);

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
     * Adds a MUST filter to search fields (AND)
     *
     * This is added in body->query->filtered->filter->bool->must[ "term" => [key=>value] ]
     *
     * @param $key
     * @param $value
     */
    public function addMustFilter($key, $value){
        $newFilter = new Term($key, $value);

        $existingFilter = $this->body()->query()->filtered()->filter()->bool()->must();
        if((array) $existingFilter === $existingFilter){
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
     * Adds a MUST_NOT filter to search fields (NOT)
     *
     * This is added in body->query->filtered->filter->bool->must_not[ "term" => [key=>value] ]
     *
     * @param $key
     * @param $value
     */
    public function addMustNotFilter($key, $value){
        $newFilter = new Term($key, $value);

        $existingFilter = $this->body()->query()->filtered()->filter()->bool()->must_not();
        if((array) $existingFilter === $existingFilter){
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
     * Adds a SHOULD filter to search fields (OR)
     *
     * This is added in body->query->filtered->filter->bool->should[ "term" => [key=>value] ]
     *
     * @param $key
     * @param $value
     */
    public function addShouldFilter($key, $value){

        // OR
        $newFilter = new Term($key, $value);

        $existingFilter = $this->body()->query()->filtered()->filter()->bool()->should();
        if((array) $existingFilter === $existingFilter){
            // If there's already filters, append
            array_push($existingFilter, $newFilter);
            $this->body()->query()->filtered()->filter()->bool()->should($existingFilter);
        }
        else {
            // if this node hasn't been set yet, set it
            $this->body()->query()->filtered()->filter()->bool()->should([$newFilter]);
        }
    }


}