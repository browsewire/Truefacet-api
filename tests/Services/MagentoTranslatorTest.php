<?php

use App\Models\ElasticSearch\Query;
use App\Services\MagentoTranslator;
use Illuminate\Foundation\Application;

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
    public function testSetAttributeFilters()
    {
        $attributes = [
            'attribA' => ['233'],
            'attribB' => ['123', '456']
        ];

        // TODO jordan redo with proper test DB objects
        //$query = $this->translator->setAttributeFilters($attributes);

        //$this->assertEquals('{"body":{"query":{"filtered":{"filter":{"bool":{"must":[{"term":{"attribA":["233"]}},{"term":{"attribB":["123","456"]}}]}}}}}}', (string) $query);
    }

    /**
     * @group elasticSearch
     * @group magentoTranslator
     */
    public function testSetCommonFilters(){

        $translator = clone $this->translator;
        $query = $translator->setCommonFilters(["1", "3"]);
        $this->assertEquals('{"body":{"query":{"filtered":{"filter":{"bool":{"must":[{"term":{"store_id":["1","3"]}},{"term":{"visibility":["2","4"]}},{"term":{"status":["1"]}}]}}}}}}', (string) $query);

        $translator->setQuery(new Query());
        $testVisibility = "5";
        $testStatus = "90";
        $query = $translator->setCommonFilters(["1", "3"], [$testVisibility], [$testStatus]);
        $this->assertEquals('{"body":{"query":{"filtered":{"filter":{"bool":{"must":[{"term":{"store_id":["1","3"]}},{"term":{"visibility":["'.$testVisibility.'"]}},{"term":{"status":["'.$testStatus.'"]}}]}}}}}}', (string) $query);
    }
}
