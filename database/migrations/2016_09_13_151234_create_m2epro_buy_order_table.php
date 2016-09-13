<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproBuyOrderTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_buy_order', function(Blueprint $table)
		{
			$table->integer('order_id')->unsigned()->primary();
			$table->integer('seller_id')->unsigned();
			$table->integer('buy_order_id')->unsigned()->index('buy_order_id');
			$table->string('buyer_name')->index('buyer_name');
			$table->string('buyer_email')->nullable()->index('buyer_email');
			$table->text('billing_address', 65535);
			$table->text('shipping_address', 65535);
			$table->string('shipping_method')->nullable();
			$table->decimal('shipping_price', 12, 4)->unsigned();
			$table->decimal('paid_amount', 12, 4)->unsigned()->index('paid_amount');
			$table->string('currency', 10);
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
		Schema::drop('m2epro_buy_order');
	}

}
