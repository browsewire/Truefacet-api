<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesFlatShipmentTrackTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_flat_shipment_track', function(Blueprint $table)
		{
			$table->increments('entity_id');
			$table->integer('parent_id')->unsigned()->index('IDX_SALES_FLAT_SHIPMENT_TRACK_PARENT_ID');
			$table->decimal('weight', 12, 4)->nullable();
			$table->decimal('qty', 12, 4)->nullable();
			$table->integer('order_id')->unsigned()->index('IDX_SALES_FLAT_SHIPMENT_TRACK_ORDER_ID');
			$table->text('track_number', 65535)->nullable();
			$table->text('description', 65535)->nullable();
			$table->string('title')->nullable();
			$table->string('carrier_code', 32)->nullable();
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
		Schema::drop('sales_flat_shipment_track');
	}

}
