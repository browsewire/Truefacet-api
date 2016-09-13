<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesShippingAggregatedOrderTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_shipping_aggregated_order', function(Blueprint $table)
		{
			$table->increments('id');
			$table->date('period')->nullable();
			$table->smallInteger('store_id')->unsigned()->nullable()->index('IDX_SALES_SHIPPING_AGGREGATED_ORDER_STORE_ID');
			$table->string('order_status', 50)->nullable();
			$table->string('shipping_description')->nullable();
			$table->integer('orders_count');
			$table->decimal('total_shipping', 12, 4)->nullable();
			$table->decimal('total_shipping_actual', 12, 4)->nullable();
			$table->unique(['period','store_id','order_status','shipping_description'], 'C05FAE47282EEA68654D0924E946761F');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sales_shipping_aggregated_order');
	}

}
