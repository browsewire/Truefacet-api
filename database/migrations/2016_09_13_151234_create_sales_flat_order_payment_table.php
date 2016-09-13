<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesFlatOrderPaymentTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_flat_order_payment', function(Blueprint $table)
		{
			$table->increments('entity_id');
			$table->integer('parent_id')->unsigned()->index('IDX_SALES_FLAT_ORDER_PAYMENT_PARENT_ID');
			$table->decimal('base_shipping_captured', 12, 4)->nullable();
			$table->decimal('shipping_captured', 12, 4)->nullable();
			$table->decimal('amount_refunded', 12, 4)->nullable();
			$table->decimal('base_amount_paid', 12, 4)->nullable();
			$table->decimal('amount_canceled', 12, 4)->nullable();
			$table->decimal('base_amount_authorized', 12, 4)->nullable();
			$table->decimal('base_amount_paid_online', 12, 4)->nullable();
			$table->decimal('base_amount_refunded_online', 12, 4)->nullable();
			$table->decimal('base_shipping_amount', 12, 4)->nullable();
			$table->decimal('shipping_amount', 12, 4)->nullable();
			$table->decimal('amount_paid', 12, 4)->nullable();
			$table->decimal('amount_authorized', 12, 4)->nullable();
			$table->decimal('base_amount_ordered', 12, 4)->nullable();
			$table->decimal('base_shipping_refunded', 12, 4)->nullable();
			$table->decimal('shipping_refunded', 12, 4)->nullable();
			$table->decimal('base_amount_refunded', 12, 4)->nullable();
			$table->decimal('amount_ordered', 12, 4)->nullable();
			$table->decimal('base_amount_canceled', 12, 4)->nullable();
			$table->boolean('ideal_transaction_checked')->nullable();
			$table->integer('quote_payment_id')->nullable();
			$table->text('additional_data', 65535)->nullable();
			$table->string('cc_exp_month')->nullable();
			$table->string('cc_ss_start_year')->nullable();
			$table->string('echeck_bank_name')->nullable();
			$table->string('method')->nullable();
			$table->string('cc_debug_request_body')->nullable();
			$table->string('cc_secure_verify')->nullable();
			$table->string('cybersource_token')->nullable();
			$table->string('ideal_issuer_title')->nullable();
			$table->string('protection_eligibility')->nullable();
			$table->string('cc_approval')->nullable();
			$table->string('cc_last4')->nullable();
			$table->string('cc_status_description')->nullable();
			$table->string('echeck_type')->nullable();
			$table->string('paybox_question_number')->nullable();
			$table->string('cc_debug_response_serialized')->nullable();
			$table->string('cc_ss_start_month')->nullable();
			$table->string('echeck_account_type')->nullable();
			$table->string('last_trans_id')->nullable();
			$table->string('cc_cid_status')->nullable();
			$table->string('cc_owner')->nullable();
			$table->string('cc_type')->nullable();
			$table->string('ideal_issuer_id')->nullable();
			$table->string('po_number')->nullable();
			$table->string('cc_exp_year')->nullable();
			$table->string('cc_status')->nullable();
			$table->string('echeck_routing_number')->nullable();
			$table->string('account_status')->nullable();
			$table->string('anet_trans_method')->nullable();
			$table->string('cc_debug_response_body')->nullable();
			$table->string('cc_ss_issue')->nullable();
			$table->string('echeck_account_name')->nullable();
			$table->string('cc_avs_status')->nullable();
			$table->string('cc_number_enc')->nullable();
			$table->string('cc_trans_id')->nullable();
			$table->string('flo2cash_account_id')->nullable();
			$table->string('paybox_request_number')->nullable();
			$table->string('address_status')->nullable();
			$table->text('additional_information', 65535)->nullable();
			$table->decimal('amount', 12, 4)->nullable();
			$table->text('cc_raw_request', 65535)->nullable();
			$table->text('cc_raw_response', 65535)->nullable();
			$table->integer('customer_payment_id')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sales_flat_order_payment');
	}

}
