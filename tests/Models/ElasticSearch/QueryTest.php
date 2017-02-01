<?php

use App\Models\ElasticSearch\Query;
use PHPFluent\ElasticQueryBuilder\Term;

class QueryTest extends TestCase {

    /** @var Query $builder */
    private $builder;

    /**
     * {@inherit}
     */
    public function setUp()
    {
        $this->builder = new Query();

        parent::setUp();
    }

    /**
     * @group elasticSearch
     * @group query
     */
    public function testCreateRange(){
        $builder = clone $this->builder;
        $range = $builder::createRange('blah', 80);
        $this->assertEquals('{"range":{"blah":{"gte":80}}}', (string) $range);

        $builder = clone $this->builder;
        $range = $builder::createRange('blah', 50, 100, 200, 300);
        $this->assertEquals('{"range":{"blah":{"gte":50,"gt":100,"lte":200,"lt":300}}}', (string) $range);

        $builder = clone $this->builder;
        $range = $builder::createRange('blah', 0, 0, 0, 0);
        $this->assertEquals('{"range":{"blah":{"gte":0,"gt":0,"lte":0,"lt":0}}}', (string) $range);
    }

    /**
     * @group elasticSearch
     * @group query
     *
     * @expectedException InvalidArgumentException
     */
    public function testCreateRangeException(){
        $builder = clone $this->builder;
        $range = $builder::createRange('blah');
    }

    /**
     * @group elasticSearch
     * @group query
     */
    public function testSetSearchIndex()
    {
        $builder = clone $this->builder;
        $builder->setSearchIndex('MyIndexNameHere');

        $this->assertEquals('{"index":"MyIndexNameHere"}', (string) $builder);
    }

    /**
     * @group elasticSearch
     * @group query
     */
    public function testSetType()
    {
        $builder = clone $this->builder;
        $builder->setType('TheTypeHere');

        $this->assertEquals('{"type":"TheTypeHere"}', (string) $builder);
    }

    /**
     * @group elasticSearch
     * @group query
     */
    public function testSetMinScore(){
        $builder = clone $this->builder;
        $builder->setMinScore(1.2);
        $this->assertEquals('{"min_score":1.2}', (string) $builder);

        // The JSON encode doesn't preserve the float type, which is fine
        $builder = new Query();
        $builder->setMinScore(1.0);
        $this->assertEquals('{"min_score":1}', (string) $builder);
    }

}
