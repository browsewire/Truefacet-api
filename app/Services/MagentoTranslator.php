<?php namespace App\Services;

use App\Exceptions\Models\ModelNotFoundException;
use App\Models\CatalogCategoryEntity;
use App\Models\CatalogCategoryEntityVarchar;
use App\Models\CoreConfigData;
use App\Models\EavAttribute;
use App\Models\ElasticSearch\Query;
use App\Models\Traits\Cacheable;
use Exception;
use Log;
use PHPFluent\ElasticQueryBuilder\Term;

/**
 * Class MagentoTranslator
 *
 * @package App\Services
 */
class MagentoTranslator {
    /**
     * @var array $attribValueIsRange Special case, where the value of the input parameter is actually a value range,
     * rather than being an option ID or an option value
     **/
    public static $attribValueIsRange = 'price';

    const INDEX_ALIAS = 'elasticsearch_brew';

    const MAGENTO_PRODUCT_STATUS_1          = "1";
    const MAGENTO_RANGE_DELIMITER           = '-';
    const MAGENTO_ADMIN_STORE_ID            = 0;
    const MAGENTO_MAIN_STORE_ID             = 1;
    const MAGENTO_VISIBILITY_NOT_VISIBLE    = "1";
    const MAGENTO_VISIBILITY_IN_CATALOG     = "2";
    const MAGENTO_VISIBILITY_IN_SEARCH      = "3";
    const MAGENTO_VISIBILITY_BOTH           = "4";

    const ES_BOOLTYPE_MUST                  = 'must';
    const ES_BOOLTYPE_MUST_NOT              = 'must_not';
    const ES_BOOLTYPE_SHOULD                = 'should';

    /** @var Query $builder */
    private $builder = null;

    public function __construct(Query $builder)
    {
        $this->builder = $builder;
    }

    /**
     * @return Query
     */
    public function getQuery(){
        return $this->builder;
    }

    /**
     * @param Query $query
     * @return Query
     */
    public function setQuery(Query $query){
        $this->builder = $query;

        return $this->builder;
    }

    /**
     * Given a URL param's value from Magento, turn it into an ElasticSearch range query
     *
     *      e.g. - price=7000-9000  ===> {"range":{"price":{"gte":7000,"lte":9000}}}
     *
     * @param string $key       The key of a URL param (eg, "price" in example above)
     * @param string $value     The value of a URL param (eg, "7000-9000 in example above)
     *
     * @return Query
     */
    public function createRange($key, $value){
        $values = explode(self::MAGENTO_RANGE_DELIMITER, $value);
        $gte = $values[0];
        $lte = isset($values[1]) ? $values[1] : null;

        return Query::createRange($key, $gte, null, $lte);
    }

    /**
     * Get search index name from DB or Redis cache
     *
     * @return null
     */
    public function getIndexAlias(){
        $config = CoreConfigData::getByPath('catalog/search/elasticsearch_alias');
        if($config){
            return $config->value;
        }
        else{
            throw new ModelNotFoundException(CoreConfigData::class, 'Cannot retrieve ElasticSearch alias');
        }
    }

    /**
     * Array of store ids to make queries on. These are used to filter:
     *  1. Filter search results
     *  2. Filter attribute option values, when creating code=>id maps
     *
     * @param bool $idsToString Whether to cast the storeIds to strings or keep them as ints. Default: true
     *
     * @return array
     *
     * @see EavAttribute::getByCode()
     * @see MagentoTranslator::setCommonFilters()
     */
    public function getStoreIds($idsToString = true){

        return $idsToString ?
            [(string) self::MAGENTO_ADMIN_STORE_ID, (string) self::MAGENTO_MAIN_STORE_ID] :
            [self::MAGENTO_ADMIN_STORE_ID, self::MAGENTO_MAIN_STORE_ID];
    }

    /**
     * @param array $attributes     Associative array of attribute codes => option_value_ids. This should be the output
     *                              of EavAttribute::buildSearchArray
     * @param array $storeIds       StoreIds used to filter the EavAttributeOptionValues, so we only get the option
     *                              values from the relevant store(s)
     * @param string $boolType      Type of Elasticsearch filter boolean.
     *                              Accepted values are: "must", "should", "must not"
     *
     * @return Query
     *
     * @throws Exception When $boolType is not an accepted value
     *
     * @see EavAttribute::buildSearchArray
     */
    public function setAttributeFilters(array $attributes, array $storeIds, $boolType = self::ES_BOOLTYPE_MUST){
        $attributes = $this->buildSearchArray($attributes, $storeIds);

        foreach ($attributes as $attribCode => $attribOptionValues) {
            $filter = null;
            if($attribCode !== self::$attribValueIsRange){
                $filter = new Term($attribCode, $attribOptionValues);
            }
            else{
                $filter = $attribOptionValues;
            }


            switch ($boolType){
                case self::ES_BOOLTYPE_MUST:
                    $this->builder->addMustFilter($filter);
                    break;
                case self::ES_BOOLTYPE_MUST_NOT:
                    $this->builder->addMustNotFilter($filter);
                    break;
                case self::ES_BOOLTYPE_SHOULD:
                    $this->builder->addShouldFilter($filter);
                    break;
                default:
                    throw new Exception("'$boolType' is an unsupported ElasticSearch boolean type");
            }
        }

        return $this->builder;
    }

    /**
     * Adds all category IDs, along with any child IDs, as SHOULD filters to the query
     *
     * @param $categoryIds
     *
     * @return Query
     */
    public function setCategoryFilters($categoryIds){
        foreach ($categoryIds as $id){
            $this->builder->addShouldFilter(new Term("categories", $id));

            $childIdsArray = $this->getChildCategoryIds($id);
            foreach($childIdsArray as $childId){
                $this->builder->addShouldFilter(new Term("categories", $childId));
            }
        }

        return $this->builder;
    }

    /**
     * Sets the visibility, status, and storeID. These are filters that exist and/or have static values no matter the
     * query.
     *
     * @param array $storeIds Store Ids to search on. Normally just "1", but sometimes both "1" and "0"
     * @param array $visibility
     * @param array $status
     *
     * @return Query
     */
    public function setCommonFilters(array $storeIds,
                                     array $visibility = [self::MAGENTO_VISIBILITY_IN_CATALOG, self::MAGENTO_VISIBILITY_BOTH],
                                     array $status = [self::MAGENTO_PRODUCT_STATUS_1]){

        $this->builder->addMustFilter(new Term('store_id', $storeIds));
        $this->builder->addMustFilter(new Term('visibility', $visibility));
        $this->builder->addMustFilter(new Term('status', $status));

        return $this->builder;
    }

    /**
     * Given an input array of attribute codes => attribute option values, this will convert that array to something
     * consumable by ElasticSearch by converting codes to IDs.
     *
     *      e.g., [ "gender" => ["Mens","Womens"] ] ==> [ "gender" => ["233","234"] ]
     *
     * Note that the IDs, even though they're numbers, are actually PHP strings
     *
     * @param array $attributes     Associative array of URL parameters
     * @param array $storeIds       StoreIds to build this array upon. These are used to filter the
     *                              EavAttributeOptionValues, so we only get the option values from
     *                              the relevant store(s)
     *
     * @return array
     *
     * @throws ModelNotFoundException
     */
    private function buildSearchArray(array $attributes, array $storeIds){
        // Output array
        $searchArray = [];

        foreach ($attributes as $attribCode => $attribOptionValues) {
            $attribute = EavAttribute::getByCode($attribCode, $storeIds, true);
            if($attribute){
                // The code, which is the key of the URL param, like 'gender' or 'brand'
                $attribCode = (string) $attribCode;
                $searchArray[$attribCode] = [];

                // When the attribCode is 'price', there is no value map. Instead, it's an ES range
                if($attribCode === self::$attribValueIsRange){
                    $prices = explode(self::MAGENTO_RANGE_DELIMITER, $attribOptionValues[0]);
                    $gte = $prices[0];
                    $lte = isset($prices[1]) ? $prices[1] : null;

                    // Returns a NEW query, that looks like: {"range":{"price":{"gte":7000,"lte":9000}}}
                    $range = Query::createRange($attribCode, $gte, null, $lte);

                    $searchArray[$attribCode][] = $range;
                }
                else{
                    // Dictionary used to match option value to option ID
                    $optionValuesMap = $attribute->buildAttributeValuesMap();

                    foreach ($attribOptionValues as $attribValue){
                        // When the attrib option value is found in the map, use the ID. If not found, just use the ID
                        // This is necessary for certain attribs like 'color', which use the option_id instead of
                        // the option's value
                        if(array_key_exists($attribValue, $optionValuesMap)){
                            $searchArray[$attribCode][] = (string) $optionValuesMap[$attribValue];
                        }
                        else{
                            $searchArray[$attribCode][] = (string) $attribValue;
                        }
                    }
                }
            }
            else{
                Log::error('Attribute with entity_code of '.$attribCode.' not found. Try checking ElasticSearchController::parseSearchInputs, and make sure it\'s in the blacklist of "attributes".');
            }
        }

        return $searchArray;
    }

    /**
     * Returns all child category IDs, if any. Result is cached at each level.
     *
     * For example, in a tree structure such as:
     *
     *       13
     *      /  \
     *     8   12
     *        /  \
     *       60  61
     *
     * There will be a Redis key/value for all nodes, not just the root (13).
     *
     * @param string $categoryId    Primary key value of CatalogCategoryEntity
     * @param array $childIds       All existing childIds that are known for this categoryId. Mainly used for the
     *                              recursive functionality
     *
     * @return array Child category IDs. Empty array if none found
     */
    private function getChildCategoryIds($categoryId, $childIds=[]){
        $redisKey = Cacheable::getRedisKey($categoryId, 'childCategoryIds', CatalogCategoryEntity::$redisPrimaryKey);

        // Can't use $this in closures, sadly
        $self = $this;
        $childIds = Cacheable::getFromCacheOrSet($redisKey, function() use ($categoryId, $childIds, $self){
            $children = CatalogCategoryEntity::getByParentId($categoryId);

            if($children->count() > 0){
                /** @var CatalogCategoryEntity $childCategory */
                foreach ($children as $childCategory){
                    $childCategoryId = $childCategory->getKey();

                    $childIds = $self->getChildCategoryIds($childCategoryId, $childIds);
                    $childIds[] = (string) $childCategoryId;
                }
            }

            return $childIds;
        }, Query::CACHED_QUERY_DEFAULT_EXPIRATION);

        return $childIds;
    }
}
