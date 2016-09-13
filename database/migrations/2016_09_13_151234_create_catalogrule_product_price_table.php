<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogruleProductPriceTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalogrule_product_price', function(Blueprint $table)
		{
			$table->increments('rule_product_price_id');
			$table->date('rule_date')->default('0000-00-00');
			$table->smallInteger('customer_group_id')->unsigned()->default(0)->index('IDX_CATALOGRULE_PRODUCT_PRICE_CUSTOMER_GROUP_ID');
			$table->integer('product_id')->unsigned()->default(0)->index('IDX_CATALOGRULE_PRODUCT_PRICE_PRODUCT_ID');
			$table->decimal('rule_price', 12, 4)->default(0.0000);
			$table->smallInteger('website_id')->unsigned()->index('IDX_CATALOGRULE_PRODUCT_PRICE_WEBSITE_ID');
			$table->date('latest_start_date')->nullable();
			$table->date('earliest_end_date')->nullable();
			$table->unique(['rule_date','website_id','customer_group_id','product_id'], 'UNQ_CATRULE_PRD_PRICE_RULE_DATE_WS_ID_CSTR_GROUP_ID_PRD_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalogrule_product_price');
	}

}
