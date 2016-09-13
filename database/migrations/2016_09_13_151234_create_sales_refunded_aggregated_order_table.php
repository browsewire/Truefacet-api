<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesRefundedAggregatedOrderTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_refunded_aggregated_order', function(Blueprint $table)
		{
			$table->increments('id');
			$table->date('period')->nullable();
			$table->smallInteger('store_id')->unsigned()->nullable()->index('IDX_SALES_REFUNDED_AGGREGATED_ORDER_STORE_ID');
			$table->string('order_status', 50)->nullable();
			$table->integer('orders_count');
			$table->decimal('refunded', 12, 4)->nullable();
			$table->decimal('online_refunded', 12, 4)->nullable();
			$table->decimal('offline_refunded', 12, 4)->nullable();
			$table->unique(['period','store_id','order_status'], 'UNQ_SALES_REFUNDED_AGGREGATED_ORDER_PERIOD_STORE_ID_ORDER_STATUS');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sales_refunded_aggregated_order');
	}

}
