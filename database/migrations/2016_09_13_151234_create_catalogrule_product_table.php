<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogruleProductTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalogrule_product', function(Blueprint $table)
		{
			$table->increments('rule_product_id');
			$table->integer('rule_id')->unsigned()->default(0)->index('IDX_CATALOGRULE_PRODUCT_RULE_ID');
			$table->integer('from_time')->unsigned()->default(0)->index('IDX_CATALOGRULE_PRODUCT_FROM_TIME');
			$table->integer('to_time')->unsigned()->default(0)->index('IDX_CATALOGRULE_PRODUCT_TO_TIME');
			$table->smallInteger('customer_group_id')->unsigned()->default(0)->index('IDX_CATALOGRULE_PRODUCT_CUSTOMER_GROUP_ID');
			$table->integer('product_id')->unsigned()->default(0)->index('IDX_CATALOGRULE_PRODUCT_PRODUCT_ID');
			$table->string('action_operator', 10)->nullable()->default('to_fixed');
			$table->decimal('action_amount', 12, 4)->default(0.0000);
			$table->smallInteger('action_stop')->default(0);
			$table->integer('sort_order')->unsigned()->default(0);
			$table->smallInteger('website_id')->unsigned()->index('IDX_CATALOGRULE_PRODUCT_WEBSITE_ID');
			$table->string('sub_simple_action', 32)->nullable();
			$table->decimal('sub_discount_amount', 12, 4)->default(0.0000);
			$table->unique(['rule_id','from_time','to_time','website_id','customer_group_id','product_id','sort_order'], 'EAA51B56FF092A0DCB795D1CEF812B7B');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalogrule_product');
	}

}
