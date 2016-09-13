<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCouponAggregatedUpdatedTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('coupon_aggregated_updated', function(Blueprint $table)
		{
			$table->increments('id');
			$table->date('period');
			$table->smallInteger('store_id')->unsigned()->nullable()->index('IDX_COUPON_AGGREGATED_UPDATED_STORE_ID');
			$table->string('order_status', 50)->nullable();
			$table->string('coupon_code', 50)->nullable();
			$table->integer('coupon_uses')->default(0);
			$table->decimal('subtotal_amount', 12, 4)->default(0.0000);
			$table->decimal('discount_amount', 12, 4)->default(0.0000);
			$table->decimal('total_amount', 12, 4)->default(0.0000);
			$table->decimal('subtotal_amount_actual', 12, 4)->default(0.0000);
			$table->decimal('discount_amount_actual', 12, 4)->default(0.0000);
			$table->decimal('total_amount_actual', 12, 4)->default(0.0000);
			$table->string('rule_name')->nullable()->index('IDX_COUPON_AGGREGATED_UPDATED_RULE_NAME');
			$table->unique(['period','store_id','order_status','coupon_code'], 'UNQ_COUPON_AGGRED_UPDATED_PERIOD_STORE_ID_ORDER_STS_COUPON_CODE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('coupon_aggregated_updated');
	}

}
