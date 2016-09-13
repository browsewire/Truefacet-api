<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesFlatShipmentGridTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_flat_shipment_grid', function(Blueprint $table)
		{
			$table->integer('entity_id')->unsigned()->primary();
			$table->smallInteger('store_id')->unsigned()->nullable()->index('IDX_SALES_FLAT_SHIPMENT_GRID_STORE_ID');
			$table->decimal('total_qty', 12, 4)->nullable()->index('IDX_SALES_FLAT_SHIPMENT_GRID_TOTAL_QTY');
			$table->integer('order_id')->unsigned()->index('IDX_SALES_FLAT_SHIPMENT_GRID_ORDER_ID');
			$table->integer('shipment_status')->nullable()->index('IDX_SALES_FLAT_SHIPMENT_GRID_SHIPMENT_STATUS');
			$table->string('increment_id', 50)->nullable()->unique('UNQ_SALES_FLAT_SHIPMENT_GRID_INCREMENT_ID');
			$table->string('order_increment_id', 50)->nullable()->index('IDX_SALES_FLAT_SHIPMENT_GRID_ORDER_INCREMENT_ID');
			$table->dateTime('created_at')->nullable()->index('IDX_SALES_FLAT_SHIPMENT_GRID_CREATED_AT');
			$table->dateTime('order_created_at')->nullable()->index('IDX_SALES_FLAT_SHIPMENT_GRID_ORDER_CREATED_AT');
			$table->string('shipping_name')->nullable()->index('IDX_SALES_FLAT_SHIPMENT_GRID_SHIPPING_NAME');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sales_flat_shipment_grid');
	}

}
