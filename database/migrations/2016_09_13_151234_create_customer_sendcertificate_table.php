<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCustomerSendcertificateTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('customer_sendcertificate', function(Blueprint $table)
		{
			$table->integer('id', true);
			$table->integer('order_id')->nullable();
			$table->integer('product_id')->nullable();
			$table->integer('seller_id')->nullable();
			$table->integer('customer_id')->nullable();
			$table->string('item_name')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('customer_sendcertificate');
	}

}
