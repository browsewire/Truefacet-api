<?php

use App\Models\ElasticSearch\Queries\BoolQuery;
use PHPFluent\ElasticQueryBuilder\Term;

class BoolQueryTest extends TestCase {

    /**
     * {@inherit}
     */
    public function setUp()
    {
        parent::setUp();
    }

    /**
     * @group elasticSearch
     * @group query
     * @group boolQuery
     */
    public function testConstruction(){
        $query = new BoolQuery();
        $this->assertEquals('{"bool":{}}', (string) $query);

        $query = new BoolQuery(true);
        $this->assertEquals('{"bool":{"_cache":true}}', (string) $query);

        $query = new BoolQuery(false);
        $this->assertEquals('{"bool":{"_cache":false}}', (string) $query);
    }

    /**
     * @group elasticSearch
     * @group query
     * @group boolQuery
     */
    public function testAddSingleClause(){
        $query = new BoolQuery();
        $query->addSingleClause(BoolQuery::BOOLTYPE_MUST, new Term('mouse','wizard'), false);
        $this->assertEquals('{"bool":{"must":[{"term":{"mouse":"wizard"}}]}}', (string) $query);
    }

    /**
     * @group elasticSearch
     * @group query
     * @group boolQuery
     *
     * @expectedException InvalidArgumentException
     * @expectedExceptionMessage BamBam is not a valid filter type
     */
    public function testTypes(){
        $myQueries = [
            new Term('termA', 'valueA'),
            new Term('termB', 'valueB'),
            new Term('termC', 'valueC'),
        ];

        $query = new BoolQuery();
        $query->addMultipleClauses(BoolQuery::BOOLTYPE_MUST, $myQueries, false);
        $this->assertEquals('{"bool":{"must":'.json_encode($myQueries).'}}', (string) $query);

        $query = new BoolQuery();
        $query->addMultipleClauses(BoolQuery::BOOLTYPE_MUST_NOT, $myQueries, false);
        $this->assertEquals('{"bool":{"must_not":'.json_encode($myQueries).'}}', (string) $query);

        $query = new BoolQuery();
        $query->addMultipleClauses(BoolQuery::BOOLTYPE_SHOULD, $myQueries, false);
        $this->assertEquals('{"bool":{"should":'.json_encode($myQueries).'}}', (string) $query);

        $query = new BoolQuery();
        $query->addMultipleClauses('BamBam', $myQueries, false);
    }

}
