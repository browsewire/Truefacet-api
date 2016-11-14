<?php

use App\Models\ElasticSearch\Queries\MultiMatchQuery;

class MultiMatchQueryTest extends TestCase {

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
     * @group multiMatchQuery
     */
    public function testConstruction(){
        $query = new MultiMatchQuery(['BestHorse'], 'XxXLeapsHighAndBoundsXxX');
        $this->assertEquals('{"multi_match":{"fields":["BestHorse"],"query":"XxXLeapsHighAndBoundsXxX"}}', (string) $query);
    }

    /**
     * @group elasticSearch
     * @group query
     * @group multiMatchQuery
     */
    public function testGetAndSetFieldName(){
        $fieldNames = [
          'BestHorse',
          'SecondBestHorse',
          'ThirdBestHorse',
          'FourthBestHorse',
        ];
        $query = new MultiMatchQuery([], 'XxXLeapsHighAndBoundsXxX');

        $query->setFieldNames($fieldNames);
        $this->assertEquals('{"multi_match":{"fields":'.json_encode($fieldNames).',"query":"XxXLeapsHighAndBoundsXxX"}}', (string) $query);

        $gottenFieldNames = $query->getFieldNames();
        $this->assertEquals($fieldNames, $gottenFieldNames);

        // QUANTUM TIME: assure we didn't change the query
        $this->assertEquals('{"multi_match":{"fields":'.json_encode($fieldNames).',"query":"XxXLeapsHighAndBoundsXxX"}}', (string) $query);
    }

    /**
     * @group elasticSearch
     * @group query
     * @group multiMatchQuery
     */
    public function testGetFieldValue(){
        $fieldNames = [
            'BestHorse',
            'SecondBestHorse',
            'ThirdBestHorse',
            'FourthBestHorse',
        ];
        $query = new MultiMatchQuery($fieldNames, 'XxXLeapsHighAndBoundsXxX');
        $fieldValue = $query->getFieldValue();

        $this->assertEquals('XxXLeapsHighAndBoundsXxX', $fieldValue);
        // QUANTUM TEST! Make sure we didn't change the query by getting value
        $this->assertEquals('{"multi_match":{"fields":'.json_encode($fieldNames).',"query":"XxXLeapsHighAndBoundsXxX"}}', (string) $query);
    }

    /**
     * @group elasticSearch
     * @group query
     * @group multiMatchQuery
     */
    public function testSetVariousFields(){
        $fieldNames = [
            'BestHorse',
            'SecondBestHorse',
            'ThirdBestHorse',
            'FourthBestHorse',
        ];

        // test AND operator
        $query = new MultiMatchQuery($fieldNames, 'XxXLeapsHighAndBoundsXxX');
        $query->setOperator(MultiMatchQuery::OPERATOR_AND);
        $this->assertEquals('{"multi_match":{"fields":'.json_encode($fieldNames).',"query":"XxXLeapsHighAndBoundsXxX","operator":"and"}}', (string) $query);

        // test OR operator
        $query = new MultiMatchQuery($fieldNames, 'XxXLeapsHighAndBoundsXxX');
        $query->setOperator(MultiMatchQuery::OPERATOR_OR);
        $this->assertEquals('{"multi_match":{"fields":'.json_encode($fieldNames).',"query":"XxXLeapsHighAndBoundsXxX","operator":"or"}}', (string) $query);

        // test types
        $query = new MultiMatchQuery($fieldNames, 'XxXLeapsHighAndBoundsXxX');
        //
        $query->setType(MultiMatchQuery::TYPE_MOST_FIELDS);
        $this->assertEquals('{"multi_match":{"fields":'.json_encode($fieldNames).',"query":"XxXLeapsHighAndBoundsXxX","type":"'.MultiMatchQuery::TYPE_MOST_FIELDS.'"}}', (string) $query);
        //
        $query->setType(MultiMatchQuery::TYPE_CROSS_FIELDS);
        $this->assertEquals('{"multi_match":{"fields":'.json_encode($fieldNames).',"query":"XxXLeapsHighAndBoundsXxX","type":"'.MultiMatchQuery::TYPE_CROSS_FIELDS.'"}}', (string) $query);
        //
        $query->setType(MultiMatchQuery::TYPE_BEST_FIELDS);
        $this->assertEquals('{"multi_match":{"fields":'.json_encode($fieldNames).',"query":"XxXLeapsHighAndBoundsXxX","type":"'.MultiMatchQuery::TYPE_BEST_FIELDS.'"}}', (string) $query);
        //
        $query->setType(MultiMatchQuery::TYPE_MATCH_PHRASE);
        $this->assertEquals('{"multi_match":{"fields":'.json_encode($fieldNames).',"query":"XxXLeapsHighAndBoundsXxX","type":"'.MultiMatchQuery::TYPE_MATCH_PHRASE.'"}}', (string) $query);
        //
        $query->setType(MultiMatchQuery::TYPE_MATCH_PHRASE_PREFIX);
        $this->assertEquals('{"multi_match":{"fields":'.json_encode($fieldNames).',"query":"XxXLeapsHighAndBoundsXxX","type":"'.MultiMatchQuery::TYPE_MATCH_PHRASE_PREFIX.'"}}', (string) $query);

        // test type and operator at same time
        $query = new MultiMatchQuery($fieldNames, 'XxXLeapsHighAndBoundsXxX');
        $query->setOperator(MultiMatchQuery::OPERATOR_OR)->setType(MultiMatchQuery::TYPE_CROSS_FIELDS);
        $this->assertEquals('{"multi_match":{"fields":'.json_encode($fieldNames).',"query":"XxXLeapsHighAndBoundsXxX","operator":"'.MultiMatchQuery::OPERATOR_OR.'","type":"'.MultiMatchQuery::TYPE_CROSS_FIELDS.'"}}', (string) $query);
    }

    /**
     * Test minimum_should_match
     *
     * @group elasticSearch
     * @group query
     * @group multiMatchQuery2
     */
    public function testMinimumShouldMatch(){
        $fieldNames = [
            'BestHorse',
            'SecondBestHorse',
            'ThirdBestHorse',
            'FourthBestHorse',
        ];

        $minShouldMatchVal = '2<80% 5<50%';
        $query = new MultiMatchQuery($fieldNames, 'XxXLeapsHighAndBoundsXxX');
        $query->setMinimumShouldMatch($minShouldMatchVal);
        $this->assertEquals('{"multi_match":{"fields":'.json_encode($fieldNames).',"query":"XxXLeapsHighAndBoundsXxX","minimum_should_match":"'.$minShouldMatchVal.'"}}', (string) $query);

        $getValue = $query->getMinimumShouldMatch();
        $this->assertEquals($minShouldMatchVal, $getValue);
    }
}
