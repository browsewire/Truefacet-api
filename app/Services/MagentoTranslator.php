<?php namespace App\Services;

use App\Exceptions\Http\HttpInvalidParamException;
use App\Exceptions\Models\AttributeCodeValueException;
use App\Exceptions\Models\InvalidAttributeValue;
use App\Exceptions\Models\ModelNotFoundException;
use App\Http\Controllers\ElasticSearch\ElasticSearchController;
use App\Models\CatalogCategoryEntity;
use App\Models\CoreConfigData;
use App\Models\EavAttribute;
use App\Models\ElasticSearch\Filters\FilteredClause;
use App\Models\ElasticSearch\Options\SortOrderOptions;
use App\Models\ElasticSearch\Queries\BoolQuery;
use App\Models\ElasticSearch\Queries\MatchQuery;
use App\Models\ElasticSearch\Queries\MultiMatchQuery;
use App\Models\ElasticSearch\Query;
use App\Models\Traits\Cacheable;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use InvalidArgumentException;
use Log;
use PHPFluent\ElasticQueryBuilder\Term;
use Symfony\Component\HttpKernel\Exception\HttpException;

/**
 * Class MagentoTranslator
 *
 * @package App\Services
 */
class MagentoTranslator {
    const MAGENTO_PRODUCT_STATUS_1          = '1';
    const MAGENTO_RANGE_DELIMITER           = '-';
    const MAGENTO_ADMIN_STORE_ID            = 0;
    const MAGENTO_MAIN_STORE_ID             = 1;
    const MAGENTO_VISIBILITY_NOT_VISIBLE    = '1';
    const MAGENTO_VISIBILITY_IN_CATALOG     = '2';
    const MAGENTO_VISIBILITY_IN_SEARCH      = '3';
    const MAGENTO_VISIBILITY_BOTH           = '4';
    const MAGENTO_FULLTEXT_MINSHOULDMATCH   = '2<100% 100<50%';

    const DOCTYPE_CATEGORY = 'category';
    const DOCTYPE_PRODUCT = 'product';

    // Minimum score of search results. Only used when there is a 'match' query (aka, search parameter). type: float.
    const SEARCH_MIN_SCORE                = 0.20;

    /**
     * @var array $attribValueIsRange Special case, where the value of the input parameter is actually a value range,
     * rather than being an option ID or an option value. Note that the values here are NOT transformed attribute
     * codes. For example, 'price' transforms to 'special_price', but only 'price' is in this array.
     **/
    public static $attribValueIsRange = [
        'case_diameter',
        'price',
    ];

    /**
     * @var array   Will only search the following fields when doing a full-text search (ie, 'match' query). To boost a
     *              specific field, add a caret with boost multiplier. For example, "name_en^2" will give "name_en"
     *              twice the importance
     */
    public static $whiteListedSearchFields = [
        'category_name_en',
        'description_en^2', // boost
        "insured_en",
        "meta_keyword_en",
        'model_en',
        'name_en^5', // Note the caret, boosting its importance
        'serial_en',
        'sizeandfit_en^3',
        'sku',
        'options_box_and_paper_en',
        "options_bracelet_strap_en",
        "options_case_en",
        "options_case_back_en",
        'options_condition_en',
        "options_dial_en",
        "options_gender_en",
        'options_manufacturer_en',
        'options_metal_type_en',
        'options_movement_en',
        'options_jewellery_type_en',
        'options_jewelry_material_type_en',
        "options_stone_type_en",
        "options_style_en",
        "options_warranty_en",
        'options_watch_brand_en^5', // boost
        'options_watch_material_type_en',
        'options_watch_type_en',
        "options_water_resistance_en",
    ];
    public static $whiteListedAutocompleteFields = [
        'name_en',
    ];

    /** @var Query $builder */
    private $builder = null;
    /** @var string Index name of ES queries */
    private $indexAlias = null;

    /** @var bool   Determines whether the results are randomized. Results are only randomized when there's just one
     *              categoryId passed in. If there is no categoryId present, or there are multiple categories
     *              passed in via the Request, then this is false
     */
    private $shouldRandomize = false;
    private $categoryToRandomize = null;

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
     * Whether the ElasticSearch query results should be randomized. Note: this value is set with buildCategoryFilters
     *
     * @return bool
     *
     * @see MagentoTranslator::buildCategoryFilters()
     */
    public function getShouldRandomize(){
        return $this->shouldRandomize;
    }

    /**
     * Gets the field name for the category to randomize results on. This is set with buildCategoryFilters
     * <br><br>
     * Note that results are ordered first by position, then by score. The randomization only occurs at the score
     * level. Meaning even when randomized, the hits are still ordered by position
     *
     * @return string|null Returns null if we should not randomize anything in the first place
     *
     * @see MagentoTranslator::buildCategoryFilters()
     */
    public function getCategoryToRandomize(){
        if($this->getShouldRandomize()){
            return 'position_category_'.$this->categoryToRandomize;
        }
        else{
            return null;
        }
    }

    /**
     * Get search index name from DB or Redis cache. Once retrieved, will set as property of this service class to
     * minimize lookups
     *
     * @return null
     */
    public function getIndexAlias(){
        if($this->indexAlias){
            return $this->indexAlias;
        }
        else{
            $redisKey = Cacheable::getRedisKey('catalog/search/elasticsearch_alias', 'path', CoreConfigData::class);

            $configObj = Cacheable::getFromCacheOrSet($redisKey, function(){
                return CoreConfigData::getByPath('catalog/search/elasticsearch_alias');
            });

            if($configObj){
                $this->indexAlias = $configObj->value;
                return $this->indexAlias;
            }
            else{
                throw new ModelNotFoundException(CoreConfigData::class, 'Cannot retrieve ElasticSearch alias');
            }
        }
    }

    /**
     * Whether an attribute code is expected to be a numerical value range or not
     *
     * @param $code
     *
     * @return bool
     */
    public function getIsAttribRange($code){
        return in_array($code, self::$attribValueIsRange, true);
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
     * Step 1: Build the attribute code's `option_value` => `option_value_id` mapping
     *      "gender" => ["Mens" => "233", "Womens" => "234", "Unisex" => "235"]
     *
     * Step 2: Convert each "code" => "values" pair into a Term("code", "option_id"):
     *      [ "gender" => ["Mens","Unisex"] ] ==> [ Term("gender","233"), Term("gender","235") ]
     *
     * Step 3: Stitch all Terms into one big SHOULD block:
     *      [ Term233, Term235 ] => bool->should->( { Term233 }, { Term235 } )
     *
     * Step 4: Stitch all SHOULD blocks into a parent MUST block. MUST can be changed via the $boolType param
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
     * @param BoolQuery $boolQuery      BoolQuery to modify. Passed by reference
     * @param array $attributes         Associative array of attribute codes => option_value_ids
     * @param array $storeIds           StoreIds used to filter the EavAttributeOptionValues, so we only get the option
     *                                  values from the relevant store(s)
     * @param string $boolType          Type of Elasticsearch filter boolean for the outer bool. Accepted values are:
     *                                  "must", "should", "must not"
     *
     * @return BoolQuery
     *
     * @throws InvalidArgumentException When $boolType is not an accepted value
     * @throws InvalidAttributeValue If receiving a non-numeric value for a range
     * @throws InvalidAttributeValue When unable to convert attrib value to its numeric ID
     */
    public function buildAttributeFilters(BoolQuery &$boolQuery, array $attributes, array $storeIds, $boolType = BoolQuery::BOOLTYPE_MUST){

        foreach ($attributes as $attribCode => $attribOptionValues) {
            // If value of attrib should be converted to a `range` query
            $attribValueIsRange = $this->getIsAttribRange($attribCode);
            // Normalize attrib values to be arrays. This helps support input params where value is a string, as opposed
            // to an array. Note that these are always raw values, so it's always array or string
            if(!is_array($attribOptionValues)){
                $attribOptionValues = [$attribOptionValues];
            }

            // The code, which is the key of the URL param, like 'gender' or 'brand'
            list($attribCode, $attribOptionValues) = $this->transformAttributePair($attribCode, $attribOptionValues);
            $attribFilter = null;

            // When the attribCode is a range, there is no value map. Instead, it's an ES range
            //      e.g. {range: {gte: x, lte: y}}
            if($attribValueIsRange){
                // Using `preg_split()` instead of `explode()` so we don't get empty strings. For example, "9000-" will
                // return ["9000",""]. But we expect just ["9000"].
//                $rangeValues = preg_split('/'.self::MAGENTO_RANGE_DELIMITER.'/', $attribOptionValues[0], 2, PREG_SPLIT_NO_EMPTY);

                $rangeValues = [];
                // Matches a range in the form {numA}-{numB}, where numA|numB are either int or float
                $matchResult = preg_match('/([0-9]*\.?[0-9]+)\-([0-9]*\.?[0-9]+)?/', $attribOptionValues[0], $rangeValues);
                $gte = (isset($rangeValues[1])) ? $rangeValues[1] : null;
                $lte = (isset($rangeValues[2])) ? $rangeValues[2] : null;
                if($matchResult === false || $matchResult === 0 || is_null($gte)){
                    throw new InvalidAttributeValue($attribCode, $attribOptionValues[0], 'Ranges must be ints or floats');
                }

                // Convert any potential floats to ints, then validate to make sure it's an integer
                //
                // First, the lower bound value ($gte)
                if(($gteFloat = filter_var($gte, FILTER_VALIDATE_FLOAT)) === true){
                    $gte = round($gteFloat, 0);
                }
                // Using a new variable so the error message will contain the passed-in value, and be more articulate
                $gteValid = filter_var($gte, FILTER_VALIDATE_INT);
                if($gteValid === false){
                    throw new InvalidAttributeValue($attribCode, $gte);
                }

                if(!is_null($lte)){
                    // Then, the upper bound value ($lte)
                    if(($lteFloat = filter_var($lte, FILTER_VALIDATE_FLOAT)) === true){
                        $lte = round($lteFloat, 0);
                    }
                    //
                    $lteValid = filter_var($lte, FILTER_VALIDATE_INT);
                    if($lteValid === false){
                        throw new InvalidAttributeValue($attribCode, $lte);
                    }
                }
                else{
                    $lteValid = null;
                }

                // Returns a NEW query, that looks like: {"range":{"price":{"gte":7000,"lte":9000}}}
                $range = Query::createRange($attribCode, $gteValid, null, $lteValid);

                $attribFilter = $range;
            }
            else{
                // If no attribute is found for the code, then skip all rest of logic
                /** @var Collection $foundAttributes */
                $foundAttributes = EavAttribute::getByCode($attribCode, $storeIds, true);
                if(!$foundAttributes ||
                    (($foundAttributes instanceof Collection) && ($foundAttributes->count() == 0))){
                    continue;
                }
                unset($foundAttributes);

                // Part 1: Build attribute map
                // ----------------------------
                // Dictionary used to match option value to option ID
                $optionValuesMap = EavAttribute::buildAttributeValuesMap($attribCode, $storeIds);
                // Used to determine if a value exists. Faster, and more accurate than in_array(). For example,
                // using `in_array()`, the value of '2478blalhblah' will match ["key" => 2478]. The same
                // will not happen with isset (and no type casting needs to happen)
                $optionValuesMapFlipped = array_flip($optionValuesMap);

                $filtersToAdd = [];

                foreach ($attribOptionValues as $attribValue){
                    // Occasionally, Magento may have manufacturer (or other attrib values) with a trailing space. eg,
                    // "Patek Philippe" brand may have a value of "Patek " due to somewhat inaccurate imports, etc
                    // (note the trailing space)
                    $attribValue = trim($attribValue);

                    // Part 2: Make the terms
                    // -----------------------
                    // When the attrib option value is found in the map as a key, use the ID. If not found, just use the
                    // value from input. This is necessary for certain attribs like 'color', which use the option_id
                    // instead of the option's value.
                    //
                    // As an example, normally:
                    //      manufacturer=Cartier    *becomes*   Term("manufacturer", "4766")
                    // But for things like 'color' which already are passed in as IDs:
                    //      color=123               *stays*     Term("color", "123")
                    //
                    if(array_key_exists($attribValue, $optionValuesMap)){
                        // For attributes like 'manufacturer', where we have to look up the ID for a
                        // passed in value of "Cartier"
                        $filtersToAdd[] = new Term($attribCode, (string) $optionValuesMap[$attribValue]);
                    }
                    else if(isset($optionValuesMapFlipped[$attribValue])){
                        // For attributes like 'color', where the ID is already passed in
                        $filtersToAdd[] = new Term($attribCode, (string) $attribValue);
                    }
                    else{
                        throw new InvalidAttributeValue($attribCode, $attribValue, 'Unable to find matching numeric ID value');
                    }
                }

                // Part 3: Add all the terms into a SHOULD block
                // ----------------------------------------------
                $attribFilter = new BoolQuery(true);
                $attribFilter->addMultipleClauses(BoolQuery::BOOLTYPE_SHOULD, $filtersToAdd);
            }

            // Part 4: Add all should blocks into MUST
            // ------------------------------------------
            // Add each attribute filter into a parent boolean block. So it becomes:
            //      { must: [ $should_attribA, $should_attribB, $range_attribC, ... ] }
            $boolQuery->addSingleClause($boolType, $attribFilter);
        }

        return $boolQuery;
    }

    /**
     * Builds category filters and sets category-specific behavior for the query
     *
     * 1. Adds all category IDs, along with any child IDs, as SHOULD filters to the query. Result will be:
     *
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
     * 2. Sets whether we should randomize the results from the ElasticSearch query. Should only randomize if there's
     *    at least one and only one categoryId
     * 3. Sets the categoryId to randomize on
     *
     * @param BoolQuery $boolQuery  BoolQuery to modify. Passed by reference
     * @param array $categoryIds    Array of categoryIds. Even if there's only one categoryId, it should still be
     *                              passed as an array
     *
     * @return BoolQuery
     *
     * @see MagentoTranslator::getShouldRandomize()
     * @see MagentoTranslator::getCategoryToRandomize()
     */
    public function buildCategoryFilters(BoolQuery &$boolQuery, array $categoryIds){
        // Whether we should randomize the results
        $this->shouldRandomize = !(empty($categoryIds) || count($categoryIds) > 1);
        if($this->shouldRandomize){
            // Set category ID to randomize on. This is used to create the field name.
            $this->categoryToRandomize = $categoryIds[0];
        }

        $categoryTerms = [];

        foreach ($categoryIds as $id){
            $categoryTerms[] = new Term("categories", (int) $id);

            $childIdsArray = $this->getChildCategoryIds($id);
            foreach($childIdsArray as $childId){
                // casting to an int prevents the value from being surrounded by double-quotes in
                // the eventual stringified JSON
                $categoryTerms[] = new Term("categories", (int) $childId);
            }
        }

        $shouldBlock = new BoolQuery(true);
        $shouldBlock->addMultipleClauses(BoolQuery::BOOLTYPE_SHOULD, $categoryTerms);

        $boolQuery->addSingleClause(BoolQuery::BOOLTYPE_MUST, $shouldBlock);

        return $boolQuery;
    }

    /**
     * Sets the visibility, status, and storeID. These are filters that exist and/or have static values no matter the
     * query. Note that $boolQuery is passed by reference.
     *
     * @param BoolQuery $boolQuery      BoolQuery to change. Passed by reference
     * @param array $storeIds           Store Ids to search on. Normally just "1", but sometimes both "1" and "0"
     * @param array $visibility         Magento visibility types to query on. See self::MAGENTO_VISIBILITY_*
     * @param array $status             Magento product status, such as enabled/disabled. See See self::MAGENTO_PRODUCT_STATUS_*
     *
     * @return BoolQuery
     */
    public function buildCommonProductFilters(BoolQuery &$boolQuery,
                                              array $storeIds,
                                              array $visibility = [self::MAGENTO_VISIBILITY_IN_CATALOG, self::MAGENTO_VISIBILITY_BOTH],
                                              array $status = [self::MAGENTO_PRODUCT_STATUS_1]){

        $boolQuery->addSingleClause(BoolQuery::BOOLTYPE_MUST, new Term('store_id', $storeIds));
        $boolQuery->addSingleClause(BoolQuery::BOOLTYPE_MUST, new Term('visibility', $visibility));
        $boolQuery->addSingleClause(BoolQuery::BOOLTYPE_MUST, new Term('status', $status));

        return $boolQuery;
    }

    /**
     * Builds 'multi_match' query from a Magento search box (in the UI). Per Magento logic, this searches only the
     * whitelisted fields. Defaults to type "cross_fields", and a "minimum_should_match" value of
     * self::MAGENTO_FULLTEXT_MINSHOULDMATCH
     *
     * @param string $searchValue The value to search for
     *
     * @return MultiMatchQuery
     *
     * @see MagentoTranslator::$whiteListedSearchFields
     * @see MatchQuery::setOperator
     */
    public function buildMultiMatchQuery($searchValue){
        $multiMatch = new MultiMatchQuery(self::$whiteListedSearchFields, $searchValue);
        $multiMatch->setType(MultiMatchQuery::TYPE_CROSS_FIELDS);
        $multiMatch->setMinimumShouldMatch(self::MAGENTO_FULLTEXT_MINSHOULDMATCH);

        return $multiMatch;
    }

    /**
     * Builds sorting array. The return value can be set directly into a Query block. For example:
     *      $query = new Query();
     *      $query->body()->$sort($returnValue);
     *
     * @param string $orderBy               "Order by" value. See ElasticSearchController::ORDER_BY*. The value is set
     *                                      during controller construction (ie, right as request comes in). If no
     *                                      value is present, a default value is set
     *                                      (ElasticSearchController::DEFAULT_ORDER)
     * @param bool $scoreFirst              When true, will set to sort by ES score first, before everything else
     * @param SortOrderOptions $sortOptions Sort options, such as ascending or descending. If not set, will default to
     *                                      descending order and SortOrderOptions defaults
     *
     * @return array
     *
     * @see ElasticSearchController::__construct
     */
    public function buildSearchSortOrder($orderBy, SortOrderOptions $sortOptions = null, $scoreFirst = false){
        $sortArray = [];

         if(!is_null($orderBy)){
            switch ($orderBy){
                case ElasticSearchController::ORDER_BY_PRICE_DESC:
                    if(is_null($sortOptions)){
                        $sortOptions = new SortOrderOptions(SortOrderOptions::ORDER_DESC);
                    }
                    $sortArray['special_price'] = $sortOptions->toArray();
                    break;
                case ElasticSearchController::ORDER_BY_PRICE_ASC:
                    if(is_null($sortOptions)){
                        $sortOptions = new SortOrderOptions(SortOrderOptions::ORDER_ASC);
                    }
                    $sortArray['special_price'] = $sortOptions->toArray();
                    break;
                case ElasticSearchController::ORDER_BY_NEW_ARRIVAL:
                    if(is_null($sortOptions)){
                        $sortOptions = new SortOrderOptions(SortOrderOptions::ORDER_DESC);
                    }
                    $sortArray['id'] = $sortOptions->toArray();
                    break;
                // Intentional fall-through, as the default is always to order new arrivals by desc order
                case ElasticSearchController::ORDER_BY_POSITION:
                default:
                    // For custom, non-position orders
                    if($orderBy !== ElasticSearchController::ORDER_BY_POSITION){
                        if(is_null($sortOptions)){
                            $sortOptions = new SortOrderOptions(SortOrderOptions::ORDER_DESC);
                        }
                        $sortArray[$orderBy] = $sortOptions->toArray();
                    }

                    // Position of product in category
                    if($this->getShouldRandomize()){
                        $positionFieldName = $this->getCategoryToRandomize();
                        // Note that the order of operations here is important. Should order first by position, then by ID
                        // and then lastly, by score
                        $sortArray[$positionFieldName] = (new SortOrderOptions(SortOrderOptions::ORDER_ASC))->toArray();
                    }
                    // 'id' is the integer form of 'entity_id'
                    $sortArray['id'] = (new SortOrderOptions(SortOrderOptions::ORDER_DESC))->toArray();
            }
        }

        if($scoreFirst){
            // Add score to the front of the array, so we sort by a document's score first before everything else
            $reversed = array_reverse($sortArray);
            $reversed['_score'] = 'desc';
            $sortArray = array_reverse($reversed);

            return $sortArray;
        }
        else{
            return array_add($sortArray, "_score", "desc");
        }
    }

    /**
     * Dumps `bool` clauses into a filtered->filter block, and optionally, a full-text `multi_match` clause, to the
     * final ES search query
     *
     * @param BoolQuery $boolQuery
     * @param MultiMatchQuery $multiMatchQuery  Default: null
     * @param float $minScore                   Minimum score of search results. Only set when $multiMatchQuery is set.
     *                                          When null, no min_score will be used. Default: self::SEARCH_MIN_SCORE
     *
     * @return Query Modified query
     *
     * @see MagentoTranslator::SEARCH_MIN_SCORE
     */
    public function setCustomSearchVals(BoolQuery $boolQuery, MultiMatchQuery $multiMatchQuery = null, $minScore = self::SEARCH_MIN_SCORE){
        // $filteredClause will eventually be tacked onto:
        //      body()->query()->bool()->must()->filtered()->[...]
        $filteredClause = new FilteredClause();
        $filteredClause->addFilter($boolQuery);

        $mustClauseContents = [
            $filteredClause
        ];

        // If there is a search query (see ElasticSearchController::PARAM_NAME_TEXT_SEARCH)
        if($multiMatchQuery){
            array_push($mustClauseContents, $multiMatchQuery);
            if($minScore){
                $this->builder->body()->setMinScore($minScore);
            }
        }

        $mainCriteria = new BoolQuery(null);
        $mainCriteria->addSingleClause(BoolQuery::BOOLTYPE_MUST, $mustClauseContents);

        if(!$this->getShouldRandomize()){
            $this->builder->body()->query($mainCriteria);
        }
        else{
            $functionScore = $this->buildRandomizationClause($mainCriteria);
            $this->builder->body()->query($functionScore);
        }

        return $this->builder;
    }

    /**
     * Wraps a query block into a "function_score" query. Normally, $mainCriteria would be the block containing both
     * the "bool" and "filter" queries that are used to define the search results. The end result will be:
     *
     *      "function_score": {
     *          <<$mainCriteria>>,
     *          "score_mode": "sum",
     *          "functions": {
     *              "random_score"{
     *                  "seed": $todaysDate
     *              }
     *          }
     *      }
     *
     * @param Query $mainCriteria   Query block that will be wrapped in a "function_score" block. Typically contains
     *                              your main block of bools and filters that define your search results
     *
     * @return Query    A "function_score" block wrapped around $mainCriteria
     */
    private function buildRandomizationClause(Query $mainCriteria){
        // Random seed is current date of form: 1900December01_Saturday
        $randomSeed = Carbon::now()->format('YFd_l');

        $functionScore = new Query();
        $functionScore->functionScore()->query($mainCriteria);

        $randomScoreClause = new Query();
        $randomScoreClause->random_score()->seed = $randomSeed;
        $functionScore->functionScore()->functions([
            $randomScoreClause
        ]);

        $functionScore->functionScore()->score_mode = 'sum';

        return $functionScore;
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
        $variableKey = $categoryId.','.implode(',', $childIds);
        $redisKey = Cacheable::getRedisKey($variableKey, 'childCategoryIds', CatalogCategoryEntity::$redisPrimaryKey);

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

    /**
     * Transforms either the attribute code or the values array, or both, based on custom logic that Magento requires
     *
     * For example, when given  a code of 'price', we actually want to search on the (ElasticSearch) field named
     * 'special_price'.
     *
     * @param string $code
     * @param array $values
     *
     * @return string
     */
    private function transformAttributePair($code, array $values){
        $transformedCode = (string) $code;
        switch ($code){
            case 'price':
                // 'price' is normally the full, retail price. Whereas 'special_price' is the discounted/promo/etc
                $transformedCode = 'special_price';
                break;
            case 'gender':
                // When filtering on gender, also filter on 'Unisex' in addition to whatever was passed in
                if(in_array('Mens',$values) || in_array('Womens',$values)){
                    array_push($values, 'Unisex');
                }
                break;
            default:
                break;
        }

        return [$transformedCode, $values];
    }
}
