<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesFlatShipmentItemTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_flat_shipment_item', function(Blueprint $table)
		{
			$table->increments('entity_id');
			$table->integer('parent_id')->unsigned()->index('IDX_SALES_FLAT_SHIPMENT_ITEM_PARENT_ID');
			$table->decimal('row_total', 12, 4)->nullable();
			$table->decimal('price', 12, 4)->nullable();
			$table->decimal('weight', 12, 4)->nullable();
			$table->decimal('qty', 12, 4)->nullable();
			$table->integer('product_id')->nullable();
			$table->integer('order_item_id')->nullable();
			$table->text('additional_data', 65535)->nullable();
			$table->text('description', 65535)->nullable();
			$table->string('name')->nullable();
			$table->string('sku')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sales_flat_shipment_item');
	}

}
