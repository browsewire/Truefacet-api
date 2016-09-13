<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductSuperAttributeLabelTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_super_attribute_label', function(Blueprint $table)
		{
			$table->increments('value_id');
			$table->integer('product_super_attribute_id')->unsigned()->default(0)->index('IDX_CAT_PRD_SPR_ATTR_LBL_PRD_SPR_ATTR_ID');
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_SUPER_ATTRIBUTE_LABEL_STORE_ID');
			$table->smallInteger('use_default')->unsigned()->nullable()->default(0);
			$table->string('value')->nullable();
			$table->unique(['product_super_attribute_id','store_id'], 'UNQ_CAT_PRD_SPR_ATTR_LBL_PRD_SPR_ATTR_ID_STORE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_super_attribute_label');
	}

}
