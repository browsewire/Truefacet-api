<?php

use App\Models\ElasticSearch\Filters\FilteredClause;

class FilteredClauseTest extends TestCase {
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
     * @group filteredClause
     *
     * @expectedException InvalidArgumentException
     * @expectedExceptionMessage The boost value should be a float
     */
    public function testConstruction(){
        $queryNoMust = new FilteredClause(false);
        $this->assertEquals('{"filtered":{}}', (string) $queryNoMust);

        $queryNoBoost = new FilteredClause();
        $this->assertEquals('{"filtered":{"query":{"bool":{"must":{"match_all":{}}}}}}', (string) $queryNoBoost);

        $queryBoost = new FilteredClause(true, 2.5);
        $this->assertEquals('{"filtered":{"query":{"bool":{"must":{"match_all":{"boost":2.5}}}}}}', (string) $queryBoost);

        $queryBoost = new FilteredClause(true, "123.0");
        $this->assertEquals('{"filtered":{"query":{"bool":{"must":{"match_all":{"boost":123}}}}}}', (string) $queryBoost);
    }

    /**
     * @group elasticSearch
     * @group query
     * @group filteredClause
     */
    public function testMatchAll(){
        $query = new FilteredClause(false);

        $query->setMatchAll(3.12);
        $this->assertEquals('{"filtered":{"query":{"bool":{"must":{"match_all":{"boost":3.12}}}}}}', (string) $query);
    }

    /**
     * @group elasticSearch
     * @group query
     * @group filteredClause
     */
    public function testAddFilter(){
        $query = new FilteredClause();

        $query->addFilter(new \App\Models\ElasticSearch\Query());
        $this->assertEquals('{"filtered":{"query":{"bool":{"must":{"match_all":{}}}},"filter":{}}}', (string) $query);
    }
}
