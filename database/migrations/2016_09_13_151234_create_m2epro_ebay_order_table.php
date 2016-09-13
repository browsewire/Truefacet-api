<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayOrderTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_order', function(Blueprint $table)
		{
			$table->integer('order_id')->unsigned()->primary();
			$table->string('ebay_order_id')->index('ebay_order_id');
			$table->integer('selling_manager_id')->unsigned()->nullable()->index('selling_manager_id');
			$table->string('buyer_name')->index('buyer_name');
			$table->string('buyer_email')->index('buyer_email');
			$table->string('buyer_user_id')->index('buyer_user_id');
			$table->string('buyer_message', 500)->nullable();
			$table->string('buyer_tax_id', 64)->nullable();
			$table->decimal('paid_amount', 12, 4)->default(0.0000)->index('paid_amount');
			$table->decimal('saved_amount', 12, 4)->unsigned()->default(0.0000);
			$table->string('currency', 10);
			$table->boolean('checkout_status')->default(0)->index('checkout_status');
			$table->boolean('shipping_status')->default(0)->index('shipping_status');
			$table->boolean('payment_status')->default(0)->index('payment_status');
			$table->text('shipping_details', 65535)->nullable();
			$table->text('payment_details', 65535)->nullable();
			$table->text('tax_details', 65535)->nullable();
			$table->dateTime('purchase_update_date')->nullable();
			$table->dateTime('purchase_create_date')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_ebay_order');
	}

}
