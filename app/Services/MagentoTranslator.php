<?php namespace App\Services;

use App\Exceptions\Models\ModelNotFoundException;
use App\Models\CatalogCategoryEntity;
use App\Models\CoreConfigData;
use App\Models\EavAttribute;
use App\Models\ElasticSearch\Query;
use App\Models\Traits\Cacheable;
use Exception;
use InvalidArgumentException;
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
     * Given an input array of attribute codes => attribute_option_values, this will build up an ES query filtering
     * them.
     *
     * Step 1: Look up the correct ID for the value:
     *      [ "gender" => ["Mens","Womens"] ] ==> [ "gender" => ["233","234"] ]
     *
     * Step 2: Separate each code's values into SHOULD blocks:
     *      [ "gender" => ["233","234"] ] ==> {should: ["gender": "233"], should: ["gender": "234"]}
     *
     * Step 3: Stitch all SHOULD blocks into a parent MUST block. MUST can be changed via the $boolType param
     *      $shouldBlock_gender, $shouldBlock_attribA ==> {must: [$shouldBlock_gender, $shouldBlock_attribA, ...]}
     *
     * Things to note
     *  - IDs, even though they're numbers, are actually PHP strings
     *  - See self::$attribValueIsRange. Those are converted into a RANGE block, instead of SHOULD
     *  - If there is no value=>id mapping found, we'll use the value. This is for attributes like "color", which have
     *    an ID passed in
     *  - Everything fails silently. If an EavAttribute does not exist for a code, it will be logged, but not throw an
     *    exception
     *
     * @param array $attributes     Associative array of attribute codes => option_value_ids
     * @param array $storeIds       StoreIds used to filter the EavAttributeOptionValues, so we only get the option
     *                              values from the relevant store(s)
     * @param string $boolType      Type of Elasticsearch filter boolean for the outer bool. Accepted values are:
     *                                  "must", "should", "must not"
     *
     * @return Query
     *
     * @throws InvalidArgumentException When $boolType is not an accepted value
     */
    public function setAttributeFilters(array $attributes, array $storeIds, $boolType = Query::BOOLTYPE_MUST){

        foreach ($attributes as $attribCode => $attribOptionValues) {
            $attribute = EavAttribute::getByCode($attribCode, $storeIds, true);


            if($attribute || ($attribCode === self::$attribValueIsRange)){
                // The code, which is the key of the URL param, like 'gender' or 'brand'
                $attribCode = (string) $attribCode;
                $attribFilter = null;
                // Part 1:
                // ---------
                // 1. Prepare each attribute_code/option_value pair, so that it first becomes a attribute_code/option_id
                // 2. When a code has multiple values (n), turn all of them into n SHOULD blocks. So we have
                //    something like {should: [codeA: value1], should: [codeA: value2], ...}
                //    Exceptions are ranges, which get turned into a {range: {gte: x, lte: y}}

                // When the attribCode is 'price', there is no value map. Instead, it's an ES range
                if($attribCode === self::$attribValueIsRange){
                    $prices = explode(self::MAGENTO_RANGE_DELIMITER, $attribOptionValues[0]);
                    $gte = $prices[0];
                    $lte = isset($prices[1]) ? $prices[1] : null;

                    // Returns a NEW query, that looks like: {"range":{"price":{"gte":7000,"lte":9000}}}
                    $range = Query::createRange($attribCode, $gte, null, $lte);

                    $attribFilter = $range;
                }
                else{
                    // Dictionary used to match option value to option ID
                    $optionValuesMap = $attribute->buildAttributeValuesMap();
                    $filtersToAdd = [];

                    foreach ($attribOptionValues as $attribValue){
                        // When the attrib option value is found in the map, use the ID. If not found, just use the
                        // value. This is necessary for certain attribs like 'color', which use the option_id
                        // instead of the option's value.
                        //
                        // As an example, normally:
                        //      manufacturer=Cartier    *becomes*   Term("manufacturer", "4766")
                        // But for things like 'color' which already are passed in as IDs:
                        //      color=123               *stays*     Term("color", "123")
                        if(array_key_exists($attribValue, $optionValuesMap)){
                            $filtersToAdd[] = new Term($attribCode, (string) $optionValuesMap[$attribValue]);
                        }
                        else{
                            $filtersToAdd[] = new Term($attribCode, (string) $attribValue);
                        }
                    }

                    $attribFilter = Query::createBool($filtersToAdd, Query::BOOLTYPE_SHOULD);
                }

                // Part 2:
                // -------
                // 1. Add each attribute filter into a parent boolean block. So it becomes:
                //          { must: [ $should_attribA, $should_attribB, $range_attribC, ... ] }

                switch ($boolType){
                    case Query::BOOLTYPE_MUST:
                        $this->builder->addMustFilter($attribFilter);
                        break;
                    case Query::BOOLTYPE_MUST_NOT:
                        $this->builder->addMustNotFilter($attribFilter);
                        break;
                    case Query::BOOLTYPE_SHOULD:
                        $this->builder->addShouldFilter($attribFilter);
                        break;
                    default:
                        throw new InvalidArgumentException("'$boolType' is an unsupported ElasticSearch boolean type");
                }

            }
            else{
                Log::error('Attribute with entity_code of '.$attribCode.' not found. Try checking ElasticSearchController::parseSearchInputs, and make sure it\'s in the blacklist of "attributes".');
            }
        }

        return $this->builder;
    }

    /**
     * Adds all category IDs, along with any child IDs, as SHOULD filters to the query. Result will be:
     *      {
     *        "must" : [
     *          $commonFilters,
     *          $attribAShould,
     *          $attribBShould,
     *          ...,
     *          $categoriesShould
     *        ]
     *      }
     *
     * @param $categoryIds
     *
     * @return Query
     */
    public function setCategoryFilters($categoryIds){
        $categoryTerms = [];

        foreach ($categoryIds as $id){
            $categoryTerms[] = new Term("categories", $id);

            $childIdsArray = $this->getChildCategoryIds($id);
            foreach($childIdsArray as $childId){
                $categoryTerms[] = new Term("categories", $childId);
            }
        }

        $categoryShouldBlock = Query::createBool($categoryTerms, Query::BOOLTYPE_SHOULD);
        $this->builder->addMustFilter($categoryShouldBlock);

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
        });

        return $childIds;
    }
}
