<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreatePaypalPaymentTransactionTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('paypal_payment_transaction', function(Blueprint $table)
		{
			$table->increments('transaction_id');
			$table->string('txn_id', 100)->nullable()->unique('UNQ_PAYPAL_PAYMENT_TRANSACTION_TXN_ID');
			$table->binary('additional_information', 65535)->nullable();
			$table->dateTime('created_at')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('paypal_payment_transaction');
	}

}
