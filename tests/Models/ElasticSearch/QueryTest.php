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
    public function testCreateBool(){
        $builder = $this->builder;

        $bool = $builder::createBool(['blah'], Query::BOOLTYPE_MUST);
        $this->assertEquals('{"bool":{"must":["blah"]}}', (string) $bool);

        $bool = $builder::createBool([new Term('labelA', 'valueA'), new Term('labelB', 'valueB')], Query::BOOLTYPE_MUST);
        $this->assertEquals('{"bool":{"must":[{"term":{"labelA":"valueA"}},{"term":{"labelB":"valueB"}}]}}', (string) $bool);

        $bool = $builder::createBool([new Term('labelA', 'valueA'), new Term('labelB', 'valueB')], Query::BOOLTYPE_MUST_NOT);
        $this->assertEquals('{"bool":{"must_not":[{"term":{"labelA":"valueA"}},{"term":{"labelB":"valueB"}}]}}', (string) $bool);

        $bool = $builder::createBool([new Term('labelA', 'valueA'), new Term('labelB', 'valueB')], Query::BOOLTYPE_SHOULD);
        $this->assertEquals('{"bool":{"should":[{"term":{"labelA":"valueA"}},{"term":{"labelB":"valueB"}}]}}', (string) $bool);

        $innerBoolA = $builder::createBool([new Term('labelA', 'valueA'), new Term('labelB', 'valueB')], Query::BOOLTYPE_SHOULD);
        $innerBoolB = $builder::createBool([new Term('labelX', 'valueA'), new Term('labelY', 'valueB')], Query::BOOLTYPE_SHOULD);
        $outerBool = $builder::createBool([$innerBoolA, $innerBoolB], Query::BOOLTYPE_MUST);

        $expected = '{"bool":{"must":[{"bool":{"should":[{"term":{"labelA":"valueA"}},{"term":{"labelB":"valueB"}}]}},{"bool":{"should":[{"term":{"labelX":"valueA"}},{"term":{"labelY":"valueB"}}]}}]}}';
        $this->assertEquals($expected, (string) $outerBool);
    }

    /**
     * @group elasticSearch
     * @group query
     *
     * @expectedException InvalidArgumentException
     */
    public function testCreateBoolException(){
        $builder = $this->builder;

        $bool = $builder::createBool(['blah'], 'this filter doesnt exist');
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
