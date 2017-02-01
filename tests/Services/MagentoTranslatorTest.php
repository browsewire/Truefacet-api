<?php

use App\Http\Controllers\ElasticSearch\ElasticSearchController;
use App\Models\CatalogCategoryEntity;
use App\Models\EavAttribute;
use App\Models\EavAttributeOption;
use App\Models\EavAttributeOptionValue;
use App\Models\ElasticSearch\Queries\BoolQuery;
use App\Models\ElasticSearch\Queries\MultiMatchQuery;
use App\Models\ElasticSearch\Query;
use App\Services\MagentoTranslator;
use Carbon\Carbon;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use PHPFluent\ElasticQueryBuilder\Term;

class MagentoTranslatorTest extends TestCase {
    // Handles rollback of any db changes
    use DatabaseMigrations;

    /** @var MagentoTranslator $translator */
    private $translator;

    /** @var  Application */
    protected $app;

    /**
     * {@inherit}
     */
    public function setUp()
    {
        $this->app = $this->createApplication();
        $this->translator = $this->app->make('App\Services\MagentoTranslator', [new Query()]);
        parent::setUp();
    }

    /**
     * @group elasticSearch
     * @group magentoTranslator
     */
    public function testGetStoreIds(){
        $storeIds = $this->translator->getStoreIds(false);
        $this->assertEquals([MagentoTranslator::MAGENTO_ADMIN_STORE_ID,MagentoTranslator::MAGENTO_MAIN_STORE_ID], $storeIds);

        $storeIds = $this->translator->getStoreIds();
        $this->assertEquals([(string)MagentoTranslator::MAGENTO_ADMIN_STORE_ID,(string)MagentoTranslator::MAGENTO_MAIN_STORE_ID], $storeIds);
    }

    /**
     * @group elasticSearch
     * @group magentoTranslator
     */
    public function testBuildAttributeFilters(){
        $store = 1;
        $attribA_Option1 = 'Horses';
        $attribA_Option2 = 'Dogs';
        $attribB_Option1 = 'Butter';


        // Attributes
        $attribA = new EavAttribute();
        $attribA->attribute_code = 'attribA';
        $attribA->save();
        $attribB = new EavAttribute();
        $attribB->attribute_code = 'attribB';
        $attribB->save();

        // First option and its value (attrib A)
        $option1 = new EavAttributeOption();
        $option1->attribute_id = $attribA->getKey();
        $option1->save();
        $option1_value = new EavAttributeOptionValue();
        $option1_value->option_id = $option1->getKey();
        $option1_value->store_id = $store;
        $option1_value->value = $attribA_Option1;
        $option1_value->save();

        // Second option and its value (attrib A)
        $option2 = new EavAttributeOption();
        $option2->attribute_id = $attribA->getKey();
        $option2->save();
        $option2_value = new EavAttributeOptionValue();
        $option2_value->option_id = $option2->getKey();
        $option2_value->store_id = $store;
        $option2_value->value = $attribA_Option2;
        $option2_value->save();

        // Third option and its value (attrib B)
        $option3 = new EavAttributeOption();
        $option3->attribute_id = $attribB->getKey();
        $option3->save();
        $option3_value = new EavAttributeOptionValue();
        $option3_value->option_id = $option3->getKey();
        $option3_value->store_id = $store;
        $option3_value->value = $attribB_Option1;
        $option3_value->save();

        $attributes = [
            'attribA' => [$attribA_Option1, $attribA_Option2],
            'attribB' => [$attribB_Option1]
        ];
        $boolQuery = new BoolQuery(true);

        // DO IT!
        $query = $this->translator->buildAttributeFilters($boolQuery, $attributes, [$store]);
        // building out expected query
        $attribAShoulds = sprintf('{"term":{"attribA":"%s"}},{"term":{"attribA":"%s"}}', $option1->getKey(), $option2->getKey());
        $attribBShoulds = sprintf('{"term":{"attribB":"%s"}}', $option3->getKey());
        $expected = '{"bool":{"_cache":true,"must":[{"bool":{"_cache":true,"should":['.$attribAShoulds.']}},{"bool":{"_cache":true,"should":['.$attribBShoulds.']}}]}}';

        $this->assertEquals($expected, (string) $query);

        // Test a range input type and whether 'price' input is handled properly
        $upperPrice = 3000;
        $lowerPrice = 5000;
        // Input is 'price', output will be 'special_price'
        $attributes = [
            'price' => [$lowerPrice.'-'.$upperPrice]
        ];
        $boolQuery = new BoolQuery(true);
        $query = $this->translator->buildAttributeFilters($boolQuery, $attributes, [$store]);

        $expected = sprintf('{"bool":{"_cache":true,"must":[{"range":{"special_price":{"gte":%s,"lte":%s}}}]}}', $lowerPrice, $upperPrice);
        $this->assertEquals($expected, (string) $query);

        // Test range with 0 values
        $upperPrice = 0;
        $lowerPrice = 0;
        // Input is 'price', output will be 'special_price'
        $attributes = [
            'price' => [$lowerPrice.'-'.$upperPrice]
        ];
        $boolQuery = new BoolQuery(true);
        $query = $this->translator->buildAttributeFilters($boolQuery, $attributes, [$store]);

        $expected = sprintf('{"bool":{"_cache":true,"must":[{"range":{"special_price":{"gte":%s,"lte":%s}}}]}}', $lowerPrice, $upperPrice);
        $this->assertEquals($expected, (string) $query);

        /*
         * Test range with bad lower bound
         * expected: failure
         */
        $upperPrice = 123;
        $lowerPrice = 'bad value';
        // Input is 'price', output will be 'special_price'
        $attributes = [
            'price' => [$lowerPrice.'-'.$upperPrice]
        ];
        $boolQuery = new BoolQuery(true);
        $errorMessage = '';
        try{
            $query = $this->translator->buildAttributeFilters($boolQuery, $attributes, [$store]);
        }
        catch(Exception $e){
            $errorMessage = $e->getMessage();
        }
        $this->assertEquals("Attribute of 'special_price' has invalid value: $lowerPrice-$upperPrice. Ranges must be ints or floats", $errorMessage);

        /*
         * Test range with bad upper bound
         * expected: should be ok. Just ignore bad upper bound
         */
        $upperPrice = 'bad value';
        $lowerPrice = 123;
        // Input is 'price', output will be 'special_price'
        $attributes = [
            'price' => [$lowerPrice.'-'.$upperPrice]
        ];
        $boolQuery = new BoolQuery(true);
        $errorMessage = '';
        $query = $this->translator->buildAttributeFilters($boolQuery, $attributes, [$store]);
        $expected = sprintf('{"bool":{"_cache":true,"must":[{"range":{"special_price":{"gte":%s}}}]}}', $lowerPrice, $upperPrice);
        $this->assertEquals($expected, (string) $query);

        /*
         * Test range with bad upper bound
         * expected: failure
         */
        $upperPrice = 'bad value';
        $lowerPrice = 'bad value';
        // Input is 'price', output will be 'special_price'
        $attributes = [
            'price' => [$lowerPrice.'-'.$upperPrice]
        ];
        $boolQuery = new BoolQuery(true);
        try{
            $query = $this->translator->buildAttributeFilters($boolQuery, $attributes, [$store]);
        }
        catch(Exception $e){
            $errorMessage = $e->getMessage();

        }
        $this->assertEquals("Attribute of 'special_price' has invalid value: $lowerPrice-$upperPrice. Ranges must be ints or floats", $errorMessage);
    }

    /**
     * Tests both the query string construction for categories, as well as the function for recursively retrieving all
     * child categoryIds given the root
     *
     * @group elasticSearch
     * @group magentoTranslator
     */
    public function testBuildCategoryFilters(){
        // Create fake categories
        $catA = new CatalogCategoryEntity();
        $catA->save();
        $catB = new CatalogCategoryEntity();
        $catB->save();
        // Level 1 children
        $catA_child = new CatalogCategoryEntity();
        $catA_child->parent_id = $catA->getKey();
        $catA_child->save();
        //
        $catB_child = new CatalogCategoryEntity();
        $catB_child->parent_id = $catB->getKey();
        $catB_child->save();
        // Level 2 children
        $catA_child_child1 = new CatalogCategoryEntity();
        $catA_child_child1->parent_id = $catA_child->getKey();
        $catA_child_child1->save();
        $catA_child_child2 = new CatalogCategoryEntity();
        $catA_child_child2->parent_id = $catA_child->getKey();
        $catA_child_child2->save();

        // And the boolquery
        $boolQuery = new BoolQuery(true);

        $result = $this->translator->buildCategoryFilters($boolQuery, [$catA->getKey(), $catB->getKey()]);
        $categoryShoulds = sprintf('{"term":{"categories":%s}},{"term":{"categories":%s}},{"term":{"categories":%s}},{"term":{"categories":%s}},{"term":{"categories":%s}},{"term":{"categories":%s}}',
            $catA->getKey(),
            $catA_child_child1->getKey(),
            $catA_child_child2->getKey(),
            $catA_child->getKey(),
            $catB->getKey(),
            $catB_child->getKey());
        $expected = '{"bool":{"_cache":true,"must":[{"bool":{"_cache":true,"should":['.$categoryShoulds.']}}]}}';
        $this->assertEquals($expected, (string) $result);
    }

    /**
     * @group elasticSearch
     * @group magentoTranslator
     */
    public function testBuildCommonProductFilters(){

        $translator = clone $this->translator;
        $boolQuery = new BoolQuery();
        $query = $translator->buildCommonProductFilters($boolQuery, ["1", "3"]);
        $this->assertEquals('{"bool":{"must":[{"term":{"store_id":["1","3"]}},{"term":{"visibility":["2","4"]}},{"term":{"status":["1"]}}]}}', (string) $query);

        $translator->setQuery(new Query());
        $testVisibility = "5";
        $testStatus = "90";
        $boolQuery = new BoolQuery();
        $query = $translator->buildCommonProductFilters($boolQuery, ["1", "3"], [$testVisibility], [$testStatus]);
        $this->assertEquals('{"bool":{"must":[{"term":{"store_id":["1","3"]}},{"term":{"visibility":["'.$testVisibility.'"]}},{"term":{"status":["'.$testStatus.'"]}}]}}', (string) $query);
    }

    /**
     * @group elasticSearch
     * @group magentoTranslator
     */
    public function testBuildMultiMatchQuery(){
        $testSearchValue = 'where is the Batman';

        $translator = clone $this->translator;
        $query = $translator->buildMultiMatchQuery($testSearchValue);
        $this->assertEquals('{"multi_match":{"fields":'.json_encode(MagentoTranslator::$whiteListedSearchFields).',"query":"'.$testSearchValue.'","type":"cross_fields","minimum_should_match":"'.MagentoTranslator::MAGENTO_FULLTEXT_MINSHOULDMATCH.'"}}', (string) $query);
    }

    /**
     * @group elasticSearch
     * @group magentoTranslator
     */
    public function testBuildSearchOrder(){
        $translator = clone $this->translator;

        // ElasticSearchController::ORDER_BY_PRICE_DESC
        $resultArray = $translator->buildSearchSortOrder(ElasticSearchController::ORDER_BY_PRICE_DESC);

        $expected = [
            'special_price' => [
                "order" => "desc",
                "missing" => "_last",
                "unmapped_type" => 'long'
            ],
            '_score' => 'desc'
        ];
        $this->assertEquals($expected, $resultArray);

        // ElasticSearchController::ORDER_BY_PRICE_ASC
        $resultArray = $translator->buildSearchSortOrder(ElasticSearchController::ORDER_BY_PRICE_ASC);
        $expected = [
            'special_price' => [
                "order" => "asc",
                "missing" => "_last",
                "unmapped_type" => 'long'
            ],
            '_score' => 'desc'
        ];
        $this->assertEquals($expected, $resultArray);

        // ElasticSearchController::ORDER_BY_NEW_ARRIVAL
        $resultArray = $translator->buildSearchSortOrder(ElasticSearchController::ORDER_BY_NEW_ARRIVAL);
        $expected = [
            'id' => [
                "order" => "desc",
                "missing" => "_last",
                "unmapped_type" => 'long'
            ],
            '_score' => 'desc'
        ];
        $this->assertEquals($expected, $resultArray);

        // ElasticSearchController::ORDER_BY_POSITION
        // Fake categories
        $testCatA = new CatalogCategoryEntity();
        $testCatA->save();
        $singleCat = [$testCatA->getKey()];
        // Set them in the translator
        $testBool = new BoolQuery(true);
        $testBool->addSingleClause(BoolQuery::BOOLTYPE_MUST, new Term('testKeyA', 'testValA'));
        $testBool = $translator->buildCategoryFilters($testBool, $singleCat);
        // Now test it
        $resultArray = $translator->buildSearchSortOrder(ElasticSearchController::ORDER_BY_POSITION);
        $expected = [
            'position_category_'.$testCatA->getKey() => [
                "order" => "asc",
                "missing" => "_last",
                "unmapped_type" => "long"
            ],
            'id' => [
                "order" => "desc",
                "missing" => "_last",
                "unmapped_type" => 'long'
            ],
            '_score' => 'desc'
        ];
        $this->assertEquals($expected, $resultArray);

        // Score first
        $resultArray = $translator->buildSearchSortOrder(ElasticSearchController::ORDER_BY_PRICE_DESC, null, true);
        $expected = [
            '_score' => 'desc',
            'special_price' => [
                "order" => "desc",
                "missing" => "_last",
                "unmapped_type" => 'long'
            ]
        ];
        $this->assertEquals($expected, $resultArray);
    }

    /**
     * @group elasticSearch
     * @group magentoTranslator
     */
    public function testSetCustomSearchVals(){
        $translator = clone $this->translator;
        $testSearchValue = 'where is the Batman';
        $testSearchFields = ['penguin','riddler','killer croc','firefly'];
        $testBool = new BoolQuery(false);
        $testBool->addSingleClause(BoolQuery::BOOLTYPE_MUST, new Term('testKeyA', 'testValA'));
        $testMultiMatch = new MultiMatchQuery($testSearchFields,$testSearchValue);
        $query = $translator->setCustomSearchVals($testBool,$testMultiMatch);
        $this->assertEquals('{"body":{"min_score":'.json_encode(MagentoTranslator::SEARCH_MIN_SCORE).',"query":{"bool":{"must":[{"filtered":{"query":{"bool":{"must":{"match_all":{}}}},"filter":{"bool":{"_cache":false,"must":[{"term":{"testKeyA":"testValA"}}]}}}},{"multi_match":{"fields":'.json_encode($testSearchFields).',"query":"'.$testSearchValue.'"}}]}}}}', (string) $query);

        $translator = clone $this->translator;
        $testSearchValue = 'where is the Batman';
        $testSearchFields = ['penguin','riddler','killer croc','firefly'];
        $testBool = new BoolQuery(false);
        $testBoolClauses = [new Term('testKeyA', 'testValA'), new Term('testKeyB', 'testValB'), new Term('testKeyC', 'testValC')];
        $testBool->addMultipleClauses(BoolQuery::BOOLTYPE_MUST, $testBoolClauses);
        $testMultiMatch = new MultiMatchQuery($testSearchFields,$testSearchValue);
        $query = $translator->setCustomSearchVals($testBool,$testMultiMatch,35.1);
        $this->assertEquals('{"body":{"min_score":'.json_encode(35.1).',"query":{"bool":{"must":[{"filtered":{"query":{"bool":{"must":{"match_all":{}}}},"filter":{"bool":{"_cache":false,"must":'.json_encode($testBoolClauses).'}}}},{"multi_match":{"fields":'.json_encode($testSearchFields).',"query":"'.$testSearchValue.'"}}]}}}}', (string) $query);
    }

    /**
     * @group elasticSearch
     * @group magentoTranslator
     */
    public function testBuildRandomized(){
        $testCatA = new CatalogCategoryEntity();
        $testCatA->save();
        $testCatB = new CatalogCategoryEntity();
        $testCatB->save();

        $singleCat = [$testCatA->getKey()];
        $multiCats = [$testCatA->getKey(),$testCatB->getKey()];

        $translator = clone $this->translator;
        $testSearchValue = 'where is the Batman';
        $testSearchFields = ['penguin','riddler','killer croc','firefly'];

        // Do NOT randomize, as we pass in multiple category IDs
        // Main Bool
        $testBool = new BoolQuery(true);
        $testBool->addSingleClause(BoolQuery::BOOLTYPE_MUST, new Term('testKeyA', 'testValA'));
        // Add categories to bool
        $translator->buildCategoryFilters($testBool, $multiCats);
        // Create multimatch
        $testMultiMatch = new MultiMatchQuery($testSearchFields,$testSearchValue);
        // Combine the bool and multimatch
        $query = $translator->setCustomSearchVals($testBool,$testMultiMatch);
        //
        $this->assertEquals('{"body":{"min_score":'.MagentoTranslator::SEARCH_MIN_SCORE.',"query":{"bool":{"must":[{"filtered":{"query":{"bool":{"must":{"match_all":{}}}},"filter":{"bool":{"_cache":true,"must":[{"term":{"testKeyA":"testValA"}},{"bool":{"_cache":true,"should":[{"term":{"categories":'.$testCatA->getKey().'}},{"term":{"categories":'.$testCatB->getKey().'}}]}}]}}}},{"multi_match":{"fields":'.json_encode($testSearchFields).',"query":"'.$testSearchValue.'"}}]}}}}', (string) $query);

        // DO Randomize, we only pass in one cat ID
        $testBool = new BoolQuery(true);
        $testBool->addSingleClause(BoolQuery::BOOLTYPE_MUST, new Term('testKeyA', 'testValA'));
        $seedString = Carbon::now()->format('YFd_l');

        // Add categories to bool
        $testBool = $translator->buildCategoryFilters($testBool, $singleCat);
        // Create multimatch
        $testMultiMatch = new MultiMatchQuery($testSearchFields,$testSearchValue);
        // Combine the bool and multimatch
        $query = $translator->setCustomSearchVals($testBool,$testMultiMatch);
        //
        $innerQuery = '{"query":{"bool":{"must":[{"filtered":{"query":{"bool":{"must":{"match_all":{}}}},"filter":{"bool":{"_cache":true,"must":[{"term":{"testKeyA":"testValA"}},{"bool":{"_cache":true,"should":[{"term":{"categories":'.$testCatA->getKey().'}}]}}]}}}},{"multi_match":{"fields":'.json_encode($testSearchFields).',"query":"'.$testSearchValue.'"}}]}}';
        $outer = '{"body":{"min_score":'.MagentoTranslator::SEARCH_MIN_SCORE.',"query":{"functionScore":'.$innerQuery.',"functions":[{"random_score":{"seed":"'.$seedString.'"}}],"score_mode":"sum"}}}}';
        $this->assertEquals($outer, (string) $query);

    }
}
