<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayOrderExternalTransactionTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_order_external_transaction', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('order_id')->unsigned()->index('order_id');
			$table->string('transaction_id')->index('transaction_id');
			$table->decimal('fee', 12, 4)->default(0.0000);
			$table->decimal('sum', 12, 4)->default(0.0000);
			$table->boolean('is_refund')->default(0);
			$table->dateTime('transaction_date');
			$table->dateTime('update_date')->nullable();
			$table->dateTime('create_date')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_ebay_order_external_transaction');
	}

}
