<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductRelationTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_relation', function(Blueprint $table)
		{
			$table->integer('parent_id')->unsigned()->default(0);
			$table->integer('child_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_RELATION_CHILD_ID');
			$table->primary(['parent_id','child_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_relation');
	}

}
