<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductLinkAttributeDecimalTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_link_attribute_decimal', function(Blueprint $table)
		{
			$table->increments('value_id');
			$table->smallInteger('product_link_attribute_id')->unsigned()->nullable()->index('IDX_CAT_PRD_LNK_ATTR_DEC_PRD_LNK_ATTR_ID');
			$table->integer('link_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_LINK_ATTRIBUTE_DECIMAL_LINK_ID');
			$table->decimal('value', 12, 4)->default(0.0000);
			$table->unique(['product_link_attribute_id','link_id'], 'UNQ_CAT_PRD_LNK_ATTR_DEC_PRD_LNK_ATTR_ID_LNK_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_link_attribute_decimal');
	}

}
