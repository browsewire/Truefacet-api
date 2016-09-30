<?php

use App\Models\ElasticSearch\Queries\BoolQuery;
use App\Models\ElasticSearch\Queries\MultiMatchQuery;
use App\Models\ElasticSearch\Query;
use App\Services\MagentoTranslator;
use Illuminate\Foundation\Application;
use PHPFluent\ElasticQueryBuilder\Term;

class MagentoTranslatorTest extends TestCase {
    // Handles rollback of any db changes
    // use DatabaseMigrations;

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
     * An request parameters array should be properly transformed
     *
     * TODO jordan needs proper testing DB set up
     */
    public function testBuildSearchArray(){
        // Test URL param name, aka attribute_code
//        $testInput = [
//            'gender' => ['MENS', 'WOMENS']
//        ];
//        $testCode = 'gender';
//        $testAttributeValuesMap = [
//            'WOMENS' => 233,
//            'MENS' => 234
//        ];
//
//        $testAttribute = new EavAttribute();
//
//        /** @var MagentoTranslator $translatorMock */
//        $translatorMock = Mockery::mock(MagentoTranslator::class);
//        $this->app->instance(MagentoTranslator::class, $translatorMock);
//
//        $translatorMock = $this->getMock(MagentoTranslator::class, ['buildSearchArray'], [new Query()]);
//
//        $results = $translatorMock->buildSearchArray([ "gender" => ["Mens","Womens"] ]);
//        print_r($results);
    }

    /**
     *
     * @group elasticSearch
     * @group magentoTranslator
     */
    public function testCreateRange(){
        // price=7000-9000  ===> {"range":{"price":{"gte":7000,"lte":9000}}}
        $range = $this->translator->createRange('blah', '1200-9000');
        $this->assertEquals('{"range":{"blah":{"gte":"1200","lte":"9000"}}}', (string) $range);

        $range = $this->translator->createRange('blah', '8000-');
        $this->assertEquals('{"range":{"blah":{"gte":"8000"}}}', (string) $range);
    }

    /**
     * TODO jordan needs proper db and redis setup for unit testing environment
     */
    public function testGetStoreIds(){

    }

    /**
     * @group elasticSearch
     * @group magentoTranslator
     *
     * @group test
     */
    public function testBuildAttributeFilters()
    {
        $attributes = [
            'attribA' => ['233'],
            'attribB' => ['123', '456']
        ];

        // TODO jordan redo with proper test DB objects
        //$query = $this->translator->buildAttributeFilters($attributes);

        //$this->assertEquals('{"body":{"query":{"filtered":{"filter":{"bool":{"must":[{"term":{"attribA":["233"]}},{"term":{"attribB":["123","456"]}}]}}}}}}', (string) $query);
    }

    /**
     * @group elasticSearch
     * @group magentoTranslator
     */
    public function testBuildCommonFilters(){

        $translator = clone $this->translator;
        $boolQuery = new BoolQuery();
        $query = $translator->buildCommonFilters($boolQuery, ["1", "3"]);
        $this->assertEquals('{"bool":{"_cache":true,"must":[{"term":{"store_id":["1","3"]}},{"term":{"visibility":["2","4"]}},{"term":{"status":["1"]}}]}}', (string) $query);

        $translator->setQuery(new Query());
        $testVisibility = "5";
        $testStatus = "90";
        $boolQuery = new BoolQuery();
        $query = $translator->buildCommonFilters($boolQuery, ["1", "3"], [$testVisibility], [$testStatus]);
        $this->assertEquals('{"bool":{"_cache":true,"must":[{"term":{"store_id":["1","3"]}},{"term":{"visibility":["'.$testVisibility.'"]}},{"term":{"status":["'.$testStatus.'"]}}]}}', (string) $query);
    }

    /**
     * @group elasticSearch
     * @group magentoTranslator
     */
    public function testBuildMatchQuery(){
        $testSearchValue = 'where is the Batman';

        $translator = clone $this->translator;
        $query = $translator->buildMultiMatchQuery($testSearchValue);
        $this->assertEquals('{"multi_match":{"fields":'.json_encode(MagentoTranslator::$whiteListedSearchFields).',"query":"'.$testSearchValue.'"}}', (string) $query);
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
}
