<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductLinkAttributeIntTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_link_attribute_int', function(Blueprint $table)
		{
			$table->increments('value_id');
			$table->smallInteger('product_link_attribute_id')->unsigned()->nullable()->index('IDX_CATALOG_PRODUCT_LINK_ATTRIBUTE_INT_PRODUCT_LINK_ATTRIBUTE_ID');
			$table->integer('link_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_LINK_ATTRIBUTE_INT_LINK_ID');
			$table->integer('value')->default(0);
			$table->unique(['product_link_attribute_id','link_id'], 'UNQ_CAT_PRD_LNK_ATTR_INT_PRD_LNK_ATTR_ID_LNK_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_link_attribute_int');
	}

}
