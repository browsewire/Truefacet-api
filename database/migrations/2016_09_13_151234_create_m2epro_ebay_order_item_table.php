<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayOrderItemTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_order_item', function(Blueprint $table)
		{
			$table->integer('order_item_id')->unsigned()->primary();
			$table->string('transaction_id', 20)->index('transaction_id');
			$table->integer('selling_manager_id')->unsigned()->nullable()->index('selling_manager_id');
			$table->decimal('item_id', 20, 0)->unsigned()->index('item_id');
			$table->string('title')->index('title');
			$table->string('sku', 64)->nullable()->index('sku');
			$table->decimal('price', 12, 4)->default(0.0000);
			$table->integer('qty_purchased')->unsigned();
			$table->text('tax_details', 65535)->nullable();
			$table->decimal('final_fee', 12, 4)->default(0.0000);
			$table->text('variation_details', 65535)->nullable();
			$table->text('tracking_details', 65535)->nullable();
			$table->boolean('unpaid_item_process_state')->default(0)->index('unpaid_item_process_state');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_ebay_order_item');
	}

}
