<?php

use Illuminate\Foundation\Testing\DatabaseMigrations;

class ExampleTest extends TestCase {
    // When a unit test requires fake database entries, make sure to use this trait. This will properly generate blank
    // tables with the correct schema (aka, migrate), then delete those tables when tests are completed (rollback).
    // The downside here is that db migrations really slow all the tests down. So only use this when needed
    use DatabaseMigrations;

	/**
	 * A basic functional test example.
	 *
     * @group exampleTests
     *
	 * @return void
	 */
	public function testBasicExample()
	{
        $attr = new \App\Models\EavAttribute();
        $attr->attribute_code = 'testCode';
        $attr->save();

        // This should always equal 1 if the migrations are done properly
        $this->assertEquals(1, $attr->getKey());
	}

}
