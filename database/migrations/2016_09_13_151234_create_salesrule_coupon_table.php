<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesruleCouponTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('salesrule_coupon', function(Blueprint $table)
		{
			$table->increments('coupon_id');
			$table->integer('rule_id')->unsigned()->index('IDX_SALESRULE_COUPON_RULE_ID');
			$table->string('code')->nullable()->unique('UNQ_SALESRULE_COUPON_CODE');
			$table->integer('usage_limit')->unsigned()->nullable();
			$table->integer('usage_per_customer')->unsigned()->nullable();
			$table->integer('times_used')->unsigned()->default(0);
			$table->dateTime('expiration_date')->nullable();
			$table->smallInteger('is_primary')->unsigned()->nullable();
			$table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
			$table->smallInteger('type')->nullable()->default(0);
			$table->unique(['rule_id','is_primary'], 'UNQ_SALESRULE_COUPON_RULE_ID_IS_PRIMARY');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('salesrule_coupon');
	}

}
