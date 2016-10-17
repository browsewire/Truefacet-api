<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductEntityTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_entity', function(Blueprint $table)
		{
			$table->increments('entity_id');
			$table->smallInteger('entity_type_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_ENTITY_ENTITY_TYPE_ID');
			$table->smallInteger('attribute_set_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_ENTITY_ATTRIBUTE_SET_ID');
			$table->string('type_id', 32)->default('simple');
			$table->string('sku', 64)->nullable()->index('IDX_CATALOG_PRODUCT_ENTITY_SKU');
			$table->timestamps();
			$table->smallInteger('has_options')->default(0);
			$table->smallInteger('required_options')->unsigned()->default(0);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_entity');
	}

}
