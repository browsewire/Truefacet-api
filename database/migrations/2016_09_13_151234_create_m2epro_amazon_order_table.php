<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproAmazonOrderTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_amazon_order', function(Blueprint $table)
		{
			$table->integer('order_id')->unsigned()->primary();
			$table->string('amazon_order_id')->index('amazon_order_id');
			$table->boolean('is_afn_channel')->default(0);
			$table->boolean('status')->default(0);
			$table->string('buyer_name')->index('buyer_name');
			$table->string('buyer_email')->nullable()->index('buyer_email');
			$table->string('shipping_service')->nullable();
			$table->text('shipping_address', 65535);
			$table->decimal('shipping_price', 12, 4)->unsigned();
			$table->decimal('paid_amount', 12, 4)->unsigned()->index('paid_amount');
			$table->text('tax_details', 65535)->nullable();
			$table->text('discount_details', 65535)->nullable();
			$table->integer('qty_shipped')->unsigned()->default(0);
			$table->integer('qty_unshipped')->unsigned()->default(0);
			$table->string('currency', 10);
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
		Schema::drop('m2epro_amazon_order');
	}

}
