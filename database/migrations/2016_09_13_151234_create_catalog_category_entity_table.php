<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogCategoryEntityTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_category_entity', function(Blueprint $table)
		{
			$table->increments('entity_id');
			$table->smallInteger('entity_type_id')->unsigned()->default(0);
			$table->smallInteger('attribute_set_id')->unsigned()->default(0);
			$table->integer('parent_id')->unsigned()->default(0);
			$table->timestamps();
			$table->string('path');
			$table->integer('position')->default(0);
			$table->integer('level')->default(0)->index('IDX_CATALOG_CATEGORY_ENTITY_LEVEL');
			$table->integer('children_count')->default(0);
			$table->index(['path','entity_id'], 'IDX_CATALOG_CATEGORY_ENTITY_PATH_ENTITY_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_category_entity');
	}

}
