<?php

use App\Models\CatalogCategoryEntity;
use App\Models\CatalogCategoryEntityVarchar;
use App\Models\CoreStore;
use App\Models\EavAttribute;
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

    /**
     * @group models
     */
	public function testGetByUrlPath(){
        $testUrlPath = 'hey/this/is/test.html';
        $categoryTypeId = 9;

        $coreWebsite = new \App\Models\CoreWebsite();
        $coreWebsite->save();
        $coreStoreGroup = new \App\Models\CoreStoreGroup($coreWebsite, 'Main');
        $coreStoreGroup->save();
        $store = new CoreStore('main', 0, true, $coreWebsite, $coreStoreGroup);
        $store->save();

        $catA = new CatalogCategoryEntity();
        $catA->save();
        $urlPathAttr = new EavAttribute();
        $urlPathAttr->entity_type_id = $categoryTypeId;
        $urlPathAttr->attribute_code = 'url_path';
        $urlPathAttr->backend_type = 'varchar';
        $urlPathAttr->save();
        $catAttribute = new CatalogCategoryEntityVarchar();
        $catAttribute->entity_type_id = $categoryTypeId;
        $catAttribute->attribute_id = $urlPathAttr->getKey();
        $catAttribute->store_id = $store->getKey();
        $catAttribute->entity_id = $catA->getKey();
        $catAttribute->value = $testUrlPath;
        $catAttribute->save();

        $returnedCategory = CatalogCategoryEntity::getByUrlPath($testUrlPath, [$store->getKey()]);
        $this->assertEquals($catA->getKey(), $returnedCategory->getKey());

        $returnedCategory = CatalogCategoryEntity::getByUrlPath('nonexistent/Url/Path', [$store->getKey()]);
        $this->assertNull($returnedCategory);
    }

}
