<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreatePaypalSettlementReportRowTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('paypal_settlement_report_row', function(Blueprint $table)
		{
			$table->increments('row_id');
			$table->integer('report_id')->unsigned()->index('IDX_PAYPAL_SETTLEMENT_REPORT_ROW_REPORT_ID');
			$table->string('transaction_id', 19)->nullable();
			$table->string('invoice_id', 127)->nullable();
			$table->string('paypal_reference_id', 19)->nullable();
			$table->string('paypal_reference_id_type', 3)->nullable();
			$table->string('transaction_event_code', 5)->nullable();
			$table->dateTime('transaction_initiation_date')->nullable();
			$table->dateTime('transaction_completion_date')->nullable();
			$table->string('transaction_debit_or_credit', 2)->default('CR');
			$table->decimal('gross_transaction_amount', 20, 6)->default(0.000000);
			$table->string('gross_transaction_currency', 3)->nullable()->default('');
			$table->string('fee_debit_or_credit', 2)->nullable();
			$table->decimal('fee_amount', 20, 6)->default(0.000000);
			$table->string('fee_currency', 3)->nullable();
			$table->string('custom_field')->nullable();
			$table->string('consumer_id', 127)->nullable();
			$table->string('payment_tracking_id')->nullable();
			$table->string('store_id', 50)->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('paypal_settlement_report_row');
	}

}
