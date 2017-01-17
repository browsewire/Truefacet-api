<?php


use App\Models\ElasticSearch\Terms\Terms;

class TermsTest extends TestCase
{
    /**
     * {@inherit}
     */
    public function setUp()
    {
        parent::setUp();
    }

    /**
     * Tests construction, casting to string type, and whether getRoot() returns correct value
     *
     * @group elasticSearch
     * @group query
     * @group terms
     */
    function testBasicFunctionality(){
        $attrName = 'testAttribute';
        $attrValue = [11,7,9];
        $myTerms = new Terms($attrName, $attrValue);
        $this->assertEquals('{"terms":{"'.$attrName.'":['.implode(',', $attrValue).']}}', (string) $myTerms);

        $root = $myTerms->getRoot();
        $this->assertEquals($myTerms->terms(), $root);
    }
}