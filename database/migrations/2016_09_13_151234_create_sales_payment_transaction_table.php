<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesPaymentTransactionTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_payment_transaction', function(Blueprint $table)
		{
			$table->increments('transaction_id');
			$table->integer('parent_id')->unsigned()->nullable()->index('IDX_SALES_PAYMENT_TRANSACTION_PARENT_ID');
			$table->integer('order_id')->unsigned()->index('IDX_SALES_PAYMENT_TRANSACTION_ORDER_ID');
			$table->integer('payment_id')->unsigned()->index('IDX_SALES_PAYMENT_TRANSACTION_PAYMENT_ID');
			$table->string('txn_id', 100)->nullable();
			$table->string('parent_txn_id', 100)->nullable();
			$table->string('txn_type', 15)->nullable();
			$table->smallInteger('is_closed')->unsigned()->default(1);
			$table->binary('additional_information', 65535)->nullable();
			$table->dateTime('created_at')->nullable();
			$table->unique(['order_id','payment_id','txn_id'], 'UNQ_SALES_PAYMENT_TRANSACTION_ORDER_ID_PAYMENT_ID_TXN_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sales_payment_transaction');
	}

}
