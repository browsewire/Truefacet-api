<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesFlatQuotePaymentTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_flat_quote_payment', function(Blueprint $table)
		{
			$table->increments('payment_id');
			$table->integer('quote_id')->unsigned()->index('IDX_SALES_FLAT_QUOTE_PAYMENT_QUOTE_ID');
			$table->timestamps();
			$table->string('method')->nullable();
			$table->string('cc_type')->nullable();
			$table->string('cc_number_enc')->nullable();
			$table->string('cc_last4')->nullable();
			$table->string('cc_cid_enc')->nullable();
			$table->string('cc_owner')->nullable();
			$table->smallInteger('cc_exp_month')->unsigned()->nullable()->default(0);
			$table->smallInteger('cc_exp_year')->unsigned()->nullable()->default(0);
			$table->string('cc_ss_owner')->nullable();
			$table->smallInteger('cc_ss_start_month')->unsigned()->nullable()->default(0);
			$table->smallInteger('cc_ss_start_year')->unsigned()->nullable()->default(0);
			$table->string('cybersource_token')->nullable()->default('');
			$table->string('paypal_correlation_id')->nullable();
			$table->string('paypal_payer_id')->nullable();
			$table->string('paypal_payer_status')->nullable();
			$table->string('po_number')->nullable();
			$table->string('ideal_issuer_id')->nullable();
			$table->string('ideal_issuer_list')->nullable();
			$table->text('additional_information', 65535)->nullable();
			$table->text('additional_data', 65535)->nullable();
			$table->string('cc_ss_issue')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sales_flat_quote_payment');
	}

}
