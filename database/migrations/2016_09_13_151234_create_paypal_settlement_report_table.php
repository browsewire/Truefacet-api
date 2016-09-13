<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreatePaypalSettlementReportTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('paypal_settlement_report', function(Blueprint $table)
		{
			$table->increments('report_id');
			$table->dateTime('report_date')->nullable();
			$table->string('account_id', 64)->nullable();
			$table->string('filename', 24)->nullable();
			$table->dateTime('last_modified')->nullable();
			$table->unique(['report_date','account_id'], 'UNQ_PAYPAL_SETTLEMENT_REPORT_REPORT_DATE_ACCOUNT_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('paypal_settlement_report');
	}

}
