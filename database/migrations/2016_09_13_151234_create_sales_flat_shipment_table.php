<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesFlatShipmentTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_flat_shipment', function(Blueprint $table)
		{
			$table->increments('entity_id');
			$table->smallInteger('store_id')->unsigned()->nullable()->index('IDX_SALES_FLAT_SHIPMENT_STORE_ID');
			$table->decimal('total_weight', 12, 4)->nullable();
			$table->decimal('total_qty', 12, 4)->nullable()->index('IDX_SALES_FLAT_SHIPMENT_TOTAL_QTY');
			$table->smallInteger('email_sent')->unsigned()->nullable();
			$table->integer('order_id')->unsigned()->index('IDX_SALES_FLAT_SHIPMENT_ORDER_ID');
			$table->integer('customer_id')->nullable();
			$table->integer('shipping_address_id')->nullable();
			$table->integer('billing_address_id')->nullable();
			$table->integer('shipment_status')->nullable();
			$table->string('increment_id', 50)->nullable()->unique('UNQ_SALES_FLAT_SHIPMENT_INCREMENT_ID');
			$table->timestamps();
			$table->text('packages', 65535)->nullable();
			$table->binary('shipping_label', 16777215)->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sales_flat_shipment');
	}

}
