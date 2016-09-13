<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesFlatInvoiceGridTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_flat_invoice_grid', function(Blueprint $table)
		{
			$table->integer('entity_id')->unsigned()->primary();
			$table->smallInteger('store_id')->unsigned()->nullable()->index('IDX_SALES_FLAT_INVOICE_GRID_STORE_ID');
			$table->decimal('base_grand_total', 12, 4)->nullable();
			$table->decimal('grand_total', 12, 4)->nullable()->index('IDX_SALES_FLAT_INVOICE_GRID_GRAND_TOTAL');
			$table->integer('order_id')->unsigned()->index('IDX_SALES_FLAT_INVOICE_GRID_ORDER_ID');
			$table->integer('state')->nullable()->index('IDX_SALES_FLAT_INVOICE_GRID_STATE');
			$table->string('store_currency_code', 3)->nullable();
			$table->string('order_currency_code', 3)->nullable();
			$table->string('base_currency_code', 3)->nullable();
			$table->string('global_currency_code', 3)->nullable();
			$table->string('increment_id', 50)->nullable()->unique('UNQ_SALES_FLAT_INVOICE_GRID_INCREMENT_ID');
			$table->string('order_increment_id', 50)->nullable()->index('IDX_SALES_FLAT_INVOICE_GRID_ORDER_INCREMENT_ID');
			$table->dateTime('created_at')->nullable()->index('IDX_SALES_FLAT_INVOICE_GRID_CREATED_AT');
			$table->dateTime('order_created_at')->nullable()->index('IDX_SALES_FLAT_INVOICE_GRID_ORDER_CREATED_AT');
			$table->string('billing_name')->nullable()->index('IDX_SALES_FLAT_INVOICE_GRID_BILLING_NAME');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sales_flat_invoice_grid');
	}

}
