<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductLinkAttributeVarcharTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_link_attribute_varchar', function(Blueprint $table)
		{
			$table->increments('value_id');
			$table->smallInteger('product_link_attribute_id')->unsigned()->default(0)->index('IDX_CAT_PRD_LNK_ATTR_VCHR_PRD_LNK_ATTR_ID');
			$table->integer('link_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_LINK_ATTRIBUTE_VARCHAR_LINK_ID');
			$table->string('value')->nullable();
			$table->unique(['product_link_attribute_id','link_id'], 'UNQ_CAT_PRD_LNK_ATTR_VCHR_PRD_LNK_ATTR_ID_LNK_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_link_attribute_varchar');
	}

}
