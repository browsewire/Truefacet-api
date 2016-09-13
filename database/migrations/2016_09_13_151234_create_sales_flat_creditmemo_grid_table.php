<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesFlatCreditmemoGridTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_flat_creditmemo_grid', function(Blueprint $table)
		{
			$table->integer('entity_id')->unsigned()->primary();
			$table->smallInteger('store_id')->unsigned()->nullable()->index('IDX_SALES_FLAT_CREDITMEMO_GRID_STORE_ID');
			$table->decimal('store_to_order_rate', 12, 4)->nullable();
			$table->decimal('base_to_order_rate', 12, 4)->nullable();
			$table->decimal('grand_total', 12, 4)->nullable()->index('IDX_SALES_FLAT_CREDITMEMO_GRID_GRAND_TOTAL');
			$table->decimal('store_to_base_rate', 12, 4)->nullable();
			$table->decimal('base_to_global_rate', 12, 4)->nullable();
			$table->decimal('base_grand_total', 12, 4)->nullable()->index('IDX_SALES_FLAT_CREDITMEMO_GRID_BASE_GRAND_TOTAL');
			$table->integer('order_id')->unsigned()->index('IDX_SALES_FLAT_CREDITMEMO_GRID_ORDER_ID');
			$table->integer('creditmemo_status')->nullable()->index('IDX_SALES_FLAT_CREDITMEMO_GRID_CREDITMEMO_STATUS');
			$table->integer('state')->nullable()->index('IDX_SALES_FLAT_CREDITMEMO_GRID_STATE');
			$table->integer('invoice_id')->nullable();
			$table->string('store_currency_code', 3)->nullable();
			$table->string('order_currency_code', 3)->nullable();
			$table->string('base_currency_code', 3)->nullable();
			$table->string('global_currency_code', 3)->nullable();
			$table->string('increment_id', 50)->nullable()->unique('UNQ_SALES_FLAT_CREDITMEMO_GRID_INCREMENT_ID');
			$table->string('order_increment_id', 50)->nullable()->index('IDX_SALES_FLAT_CREDITMEMO_GRID_ORDER_INCREMENT_ID');
			$table->dateTime('created_at')->nullable()->index('IDX_SALES_FLAT_CREDITMEMO_GRID_CREATED_AT');
			$table->dateTime('order_created_at')->nullable()->index('IDX_SALES_FLAT_CREDITMEMO_GRID_ORDER_CREATED_AT');
			$table->string('billing_name')->nullable()->index('IDX_SALES_FLAT_CREDITMEMO_GRID_BILLING_NAME');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sales_flat_creditmemo_grid');
	}

}
