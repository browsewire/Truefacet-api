<?php

use App\Models\CatalogCategoryEntity;
use Illuminate\Foundation\Testing\DatabaseMigrations;

class CatalogCategoryEntityTest extends TestCase {
    // When a unit test requires fake database entries, make sure to use this trait. This will properly generate blank
    // tables with the correct schema (aka, migrate), then delete those tables when tests are completed (rollback).
    // The downside here is that db migrations really slow all the tests down. So only use this when needed
    use DatabaseMigrations;

	/**
     * @group models
	 */
	public function testGetChildCategoryIds(){
        // Create fake categories
        $catA = new CatalogCategoryEntity();
        $catA->save();
        $catB = new CatalogCategoryEntity();
        $catB->save();
        // Level 1 children
        $catA_child = new CatalogCategoryEntity();
        $catA_child->parent_id = $catA->getKey();
        $catA_child->save();
        //
        $catB_child = new CatalogCategoryEntity();
        $catB_child->parent_id = $catB->getKey();
        $catB_child->save();
        // Level 2 children
        $catA_child_child1 = new CatalogCategoryEntity();
        $catA_child_child1->parent_id = $catA_child->getKey();
        $catA_child_child1->save();
        $catA_child_child2 = new CatalogCategoryEntity();
        $catA_child_child2->parent_id = $catA_child->getKey();
        $catA_child_child2->save();

        $childIds = $catA->getChildCategoryIds();
        $expectedArray = [$catA_child_child1->getKey(), $catA_child_child2->getKey(), $catA_child->getKey()];
        $this->assertEquals($expectedArray, $childIds);
	}

}
