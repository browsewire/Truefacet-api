<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesFlatOrderGridTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_flat_order_grid', function(Blueprint $table)
		{
			$table->integer('entity_id')->unsigned()->primary();
			$table->string('status', 32)->nullable()->index('IDX_SALES_FLAT_ORDER_GRID_STATUS');
			$table->smallInteger('store_id')->unsigned()->nullable()->index('IDX_SALES_FLAT_ORDER_GRID_STORE_ID');
			$table->string('store_name')->nullable();
			$table->integer('customer_id')->unsigned()->nullable()->index('IDX_SALES_FLAT_ORDER_GRID_CUSTOMER_ID');
			$table->decimal('base_grand_total', 12, 4)->nullable()->index('IDX_SALES_FLAT_ORDER_GRID_BASE_GRAND_TOTAL');
			$table->decimal('base_total_paid', 12, 4)->nullable()->index('IDX_SALES_FLAT_ORDER_GRID_BASE_TOTAL_PAID');
			$table->decimal('grand_total', 12, 4)->nullable()->index('IDX_SALES_FLAT_ORDER_GRID_GRAND_TOTAL');
			$table->decimal('total_paid', 12, 4)->nullable()->index('IDX_SALES_FLAT_ORDER_GRID_TOTAL_PAID');
			$table->string('increment_id', 50)->nullable()->unique('UNQ_SALES_FLAT_ORDER_GRID_INCREMENT_ID');
			$table->string('base_currency_code', 3)->nullable();
			$table->string('order_currency_code')->nullable();
			$table->string('shipping_name')->nullable()->index('IDX_SALES_FLAT_ORDER_GRID_SHIPPING_NAME');
			$table->string('billing_name')->nullable()->index('IDX_SALES_FLAT_ORDER_GRID_BILLING_NAME');
			$table->timestamps();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sales_flat_order_grid');
	}

}
