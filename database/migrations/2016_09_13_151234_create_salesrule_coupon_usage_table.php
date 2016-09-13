<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesruleCouponUsageTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('salesrule_coupon_usage', function(Blueprint $table)
		{
			$table->integer('coupon_id')->unsigned()->index('IDX_SALESRULE_COUPON_USAGE_COUPON_ID');
			$table->integer('customer_id')->unsigned()->index('IDX_SALESRULE_COUPON_USAGE_CUSTOMER_ID');
			$table->integer('times_used')->unsigned()->default(0);
			$table->primary(['coupon_id','customer_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('salesrule_coupon_usage');
	}

}
