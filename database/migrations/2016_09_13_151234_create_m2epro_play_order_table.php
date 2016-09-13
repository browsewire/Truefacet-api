<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproPlayOrderTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_play_order', function(Blueprint $table)
		{
			$table->integer('order_id')->unsigned()->primary();
			$table->integer('play_order_id')->unsigned()->index('play_order_id');
			$table->string('buyer_name')->index('buyer_name');
			$table->string('buyer_email')->nullable()->index('buyer_email');
			$table->boolean('status')->default(0)->index('status');
			$table->boolean('shipping_status')->default(0)->index('shipping_status');
			$table->text('shipping_address', 65535);
			$table->decimal('shipping_price', 12, 4)->unsigned()->default(0.0000);
			$table->decimal('paid_amount', 12, 4)->unsigned()->default(0.0000)->index('paid_amount');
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
		Schema::drop('m2epro_play_order');
	}

}
