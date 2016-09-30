<?php

use App\Models\ElasticSearch\Queries\MatchQuery;

class MatchQueryTest extends TestCase {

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
     * @group matchQuery
     */
    public function testConstruction(){
        $query = new MatchQuery('BestHorse');
        $this->assertEquals('{"match":{"BestHorse":{}}}', (string) $query);

        $query = new MatchQuery('BestHorse', 'XxXLeapsHighAndBoundsXxX');
        $this->assertEquals('{"match":{"BestHorse":{"query":"XxXLeapsHighAndBoundsXxX"}}}', (string) $query);

    }

    /**
     * @group elasticSearch
     * @group query
     * @group matchQuery
     */
    public function testGetFieldName(){
        $query = new MatchQuery('BestHorse');
        $fieldName = $query->getFieldName();

        $this->assertEquals('BestHorse', (string) $fieldName);
    }

    /**
     * @group elasticSearch
     * @group query
     * @group matchQuery
     */
    public function testGetFieldValue(){
        $testValue = 'BlorkBahBlork';
        $query = new MatchQuery('BestHorse', $testValue);
        $fieldValue = $query->getFieldValue();

        $this->assertEquals($testValue, $fieldValue);
        // QUANTUM TEST! Make sure we didn't change the query by getting value
        $this->assertEquals('{"match":{"BestHorse":{"query":"'.$testValue.'"}}}', (string) $query);
    }

    /**
     * @group elasticSearch
     * @group query
     * @group matchQuery
     */
    public function testSetVariousFields(){
        // test AND operator
        $query = new MatchQuery('BestHorse');
        $query->setFieldValue('SwiftRacer');
        $query->setOperator(MatchQuery::OPERATOR_AND);
        $this->assertEquals('{"match":{"BestHorse":{"query":"SwiftRacer","operator":"and"}}}', (string) $query);
        // test OR operator
        $query = new MatchQuery('BestHorse');
        $query->setFieldValue('SwiftRacer');
        $query->setOperator(MatchQuery::OPERATOR_OR);
        $this->assertEquals('{"match":{"BestHorse":{"query":"SwiftRacer","operator":"or"}}}', (string) $query);

        // test types
        $query = new MatchQuery('BestHorse');
        $query->setFieldValue('SwiftRacer');
        $query->setType(MatchQuery::TYPE_MATCH_PHRASE);
        $this->assertEquals('{"match":{"BestHorse":{"query":"SwiftRacer","type":"phrase"}}}', (string) $query);
        //
        $query->setType(MatchQuery::TYPE_MATCH_PHRASE_PREFIX);
        $this->assertEquals('{"match":{"BestHorse":{"query":"SwiftRacer","type":"phrase_prefix"}}}', (string) $query);
        //
        // this should remove the type prop
        $query->setType(MatchQuery::TYPE_MATCH);
        $this->assertEquals('{"match":{"BestHorse":{"query":"SwiftRacer"}}}', (string) $query);

        // test type and operator at same time
        $query = new MatchQuery('BestHorse');
        $query->setFieldValue('SwiftRacer');
        $query->setOperator(MatchQuery::OPERATOR_OR)->setType(MatchQuery::TYPE_MATCH_PHRASE);
        $this->assertEquals('{"match":{"BestHorse":{"query":"SwiftRacer","operator":"or","type":"phrase"}}}', (string) $query);
    }
}
