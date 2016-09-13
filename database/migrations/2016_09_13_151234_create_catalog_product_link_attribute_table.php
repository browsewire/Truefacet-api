<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductLinkAttributeTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_link_attribute', function(Blueprint $table)
		{
			$table->smallInteger('product_link_attribute_id', true)->unsigned();
			$table->smallInteger('link_type_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_LINK_ATTRIBUTE_LINK_TYPE_ID');
			$table->string('product_link_attribute_code', 32);
			$table->string('data_type', 32);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_link_attribute');
	}

}
