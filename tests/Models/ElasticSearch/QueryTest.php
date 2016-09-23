<?php

use App\Models\ElasticSearch\Query;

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
    }

    /**
     * @group elasticSearch
     * @group query
     *
     * @expectedException LogicException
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
    public function testAddMustFilter()
    {
        $builder = clone $this->builder;

        // Ensure it works initially
        $testTerm = new \PHPFluent\ElasticQueryBuilder\Term('horseName', 'BamBam');
        $builder->addMustFilter($testTerm);
        $this->assertEquals('{"body":{"query":{"filtered":{"filter":{"bool":{"must":[{"term":{"horseName":"BamBam"}}]}}}}}}', (string) $builder);

        // Ensure that additional filters are appended correctly and don't delete initial one
        $builder->addMustFilter(["SecondMUUUUSTFilter" => 'whawhawhawhawha']);
        $this->assertEquals('{"body":{"query":{"filtered":{"filter":{"bool":{"must":[{"term":{"horseName":"BamBam"}},{"SecondMUUUUSTFilter":"whawhawhawhawha"}]}}}}}}', (string) $builder);

        // Test replace. this should delete any existing filters
        $builder->addMustFilter($testTerm, true);
        $this->assertEquals('{"body":{"query":{"filtered":{"filter":{"bool":{"must":[{"term":{"horseName":"BamBam"}}]}}}}}}', (string) $builder);
    }

    /**
     * @group elasticSearch
     * @group query
     */
    public function testAddMustNotFilter()
    {
        $builder = clone $this->builder;

        // Ensure it works initially
        $testTerm = new \PHPFluent\ElasticQueryBuilder\Term('horseName', 'BamBam');
        $builder->addMustNotFilter($testTerm);
        $this->assertEquals('{"body":{"query":{"filtered":{"filter":{"bool":{"must_not":[{"term":{"horseName":"BamBam"}}]}}}}}}', (string) $builder);

        // Ensure that additional filters are appended correctly and don't delete initial one
        $builder->addMustNotFilter(["HorsesSay" => 'neigh']);
        $this->assertEquals('{"body":{"query":{"filtered":{"filter":{"bool":{"must_not":[{"term":{"horseName":"BamBam"}},{"HorsesSay":"neigh"}]}}}}}}', (string) $builder);

        $builder->addMustNotFilter($testTerm, true);
        $this->assertEquals('{"body":{"query":{"filtered":{"filter":{"bool":{"must_not":[{"term":{"horseName":"BamBam"}}]}}}}}}', (string) $builder);
    }

    /**
     * @group elasticSearch
     * @group query
     */
    public function testAddShouldFilter()
    {
        $builder = clone $this->builder;

        // Ensure it works initially
        $testTerm = new \PHPFluent\ElasticQueryBuilder\Term('horseName', 'BamBam');
        $builder->addShouldFilter($testTerm);
        $this->assertEquals('{"body":{"query":{"filtered":{"filter":{"bool":{"should":[{"term":{"horseName":"BamBam"}}]}}}}}}', (string) $builder);

        // Ensure that additional filters are appended correctly and don't delete initial one
        $builder->addShouldFilter(["Tumor" => "It's not a tumor"]);
        $this->assertEquals('{"body":{"query":{"filtered":{"filter":{"bool":{"should":[{"term":{"horseName":"BamBam"}},{"Tumor":"It\'s not a tumor"}]}}}}}}', (string) $builder);

        $builder->addShouldFilter($testTerm, true);
        $this->assertEquals('{"body":{"query":{"filtered":{"filter":{"bool":{"should":[{"term":{"horseName":"BamBam"}}]}}}}}}', (string) $builder);
    }

}
