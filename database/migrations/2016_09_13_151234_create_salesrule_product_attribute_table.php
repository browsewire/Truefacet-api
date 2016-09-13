<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesruleProductAttributeTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('salesrule_product_attribute', function(Blueprint $table)
		{
			$table->integer('rule_id')->unsigned();
			$table->smallInteger('website_id')->unsigned()->index('IDX_SALESRULE_PRODUCT_ATTRIBUTE_WEBSITE_ID');
			$table->smallInteger('customer_group_id')->unsigned()->index('IDX_SALESRULE_PRODUCT_ATTRIBUTE_CUSTOMER_GROUP_ID');
			$table->smallInteger('attribute_id')->unsigned()->index('IDX_SALESRULE_PRODUCT_ATTRIBUTE_ATTRIBUTE_ID');
			$table->primary(['rule_id','website_id','customer_group_id','attribute_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('salesrule_product_attribute');
	}

}
