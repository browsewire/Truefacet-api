<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesOrderAggregatedCreatedTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_order_aggregated_created', function(Blueprint $table)
		{
			$table->increments('id');
			$table->date('period')->nullable();
			$table->smallInteger('store_id')->unsigned()->nullable()->index('IDX_SALES_ORDER_AGGREGATED_CREATED_STORE_ID');
			$table->string('order_status', 50);
			$table->integer('orders_count');
			$table->decimal('total_qty_ordered', 12, 4)->default(0.0000);
			$table->decimal('total_qty_invoiced', 12, 4)->default(0.0000);
			$table->decimal('total_income_amount', 12, 4)->default(0.0000);
			$table->decimal('total_revenue_amount', 12, 4)->default(0.0000);
			$table->decimal('total_profit_amount', 12, 4)->default(0.0000);
			$table->decimal('total_invoiced_amount', 12, 4)->default(0.0000);
			$table->decimal('total_canceled_amount', 12, 4)->default(0.0000);
			$table->decimal('total_paid_amount', 12, 4)->default(0.0000);
			$table->decimal('total_refunded_amount', 12, 4)->default(0.0000);
			$table->decimal('total_tax_amount', 12, 4)->default(0.0000);
			$table->decimal('total_tax_amount_actual', 12, 4)->default(0.0000);
			$table->decimal('total_shipping_amount', 12, 4)->default(0.0000);
			$table->decimal('total_shipping_amount_actual', 12, 4)->default(0.0000);
			$table->decimal('total_discount_amount', 12, 4)->default(0.0000);
			$table->decimal('total_discount_amount_actual', 12, 4)->default(0.0000);
			$table->unique(['period','store_id','order_status'], 'UNQ_SALES_ORDER_AGGREGATED_CREATED_PERIOD_STORE_ID_ORDER_STATUS');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sales_order_aggregated_created');
	}

}
