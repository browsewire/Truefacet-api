<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductSuperAttributePricingTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_super_attribute_pricing', function(Blueprint $table)
		{
			$table->increments('value_id');
			$table->integer('product_super_attribute_id')->unsigned()->default(0)->index('IDX_CAT_PRD_SPR_ATTR_PRICING_PRD_SPR_ATTR_ID');
			$table->string('value_index');
			$table->smallInteger('is_percent')->unsigned()->nullable()->default(0);
			$table->decimal('pricing_value', 12, 4)->nullable();
			$table->smallInteger('website_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_SUPER_ATTRIBUTE_PRICING_WEBSITE_ID');
			$table->unique(['product_super_attribute_id','value_index','website_id'], 'UNQ_CAT_PRD_SPR_ATTR_PRICING_PRD_SPR_ATTR_ID_VAL_IDX_WS_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_super_attribute_pricing');
	}

}
