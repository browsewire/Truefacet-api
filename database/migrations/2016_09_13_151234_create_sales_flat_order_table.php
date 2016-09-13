<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesFlatOrderTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_flat_order', function(Blueprint $table)
		{
			$table->increments('entity_id');
			$table->string('state', 32)->nullable()->index('IDX_SALES_FLAT_ORDER_STATE');
			$table->string('status', 32)->nullable()->index('IDX_SALES_FLAT_ORDER_STATUS');
			$table->string('coupon_code')->nullable();
			$table->string('protect_code')->nullable();
			$table->string('shipping_description')->nullable();
			$table->smallInteger('is_virtual')->unsigned()->nullable();
			$table->smallInteger('store_id')->unsigned()->nullable()->index('IDX_SALES_FLAT_ORDER_STORE_ID');
			$table->integer('customer_id')->unsigned()->nullable()->index('IDX_SALES_FLAT_ORDER_CUSTOMER_ID');
			$table->decimal('base_discount_amount', 12, 4)->nullable();
			$table->decimal('base_discount_canceled', 12, 4)->nullable();
			$table->decimal('base_discount_invoiced', 12, 4)->nullable();
			$table->decimal('base_discount_refunded', 12, 4)->nullable();
			$table->decimal('base_grand_total', 12, 4)->nullable();
			$table->decimal('base_shipping_amount', 12, 4)->nullable();
			$table->decimal('base_shipping_canceled', 12, 4)->nullable();
			$table->decimal('base_shipping_invoiced', 12, 4)->nullable();
			$table->decimal('base_shipping_refunded', 12, 4)->nullable();
			$table->decimal('base_shipping_tax_amount', 12, 4)->nullable();
			$table->decimal('base_shipping_tax_refunded', 12, 4)->nullable();
			$table->decimal('base_subtotal', 12, 4)->nullable();
			$table->decimal('base_subtotal_canceled', 12, 4)->nullable();
			$table->decimal('base_subtotal_invoiced', 12, 4)->nullable();
			$table->decimal('base_subtotal_refunded', 12, 4)->nullable();
			$table->decimal('base_tax_amount', 12, 4)->nullable();
			$table->decimal('base_tax_canceled', 12, 4)->nullable();
			$table->decimal('base_tax_invoiced', 12, 4)->nullable();
			$table->decimal('base_tax_refunded', 12, 4)->nullable();
			$table->decimal('base_to_global_rate', 12, 4)->nullable();
			$table->decimal('base_to_order_rate', 12, 4)->nullable();
			$table->decimal('base_total_canceled', 12, 4)->nullable();
			$table->decimal('base_total_invoiced', 12, 4)->nullable();
			$table->decimal('base_total_invoiced_cost', 12, 4)->nullable();
			$table->decimal('base_total_offline_refunded', 12, 4)->nullable();
			$table->decimal('base_total_online_refunded', 12, 4)->nullable();
			$table->decimal('base_total_paid', 12, 4)->nullable();
			$table->decimal('base_total_qty_ordered', 12, 4)->nullable();
			$table->decimal('base_total_refunded', 12, 4)->nullable();
			$table->decimal('discount_amount', 12, 4)->nullable();
			$table->decimal('discount_canceled', 12, 4)->nullable();
			$table->decimal('discount_invoiced', 12, 4)->nullable();
			$table->decimal('discount_refunded', 12, 4)->nullable();
			$table->decimal('grand_total', 12, 4)->nullable();
			$table->decimal('shipping_amount', 12, 4)->nullable();
			$table->decimal('shipping_canceled', 12, 4)->nullable();
			$table->decimal('shipping_invoiced', 12, 4)->nullable();
			$table->decimal('shipping_refunded', 12, 4)->nullable();
			$table->decimal('shipping_tax_amount', 12, 4)->nullable();
			$table->decimal('shipping_tax_refunded', 12, 4)->nullable();
			$table->decimal('store_to_base_rate', 12, 4)->nullable();
			$table->decimal('store_to_order_rate', 12, 4)->nullable();
			$table->decimal('subtotal', 12, 4)->nullable();
			$table->decimal('subtotal_canceled', 12, 4)->nullable();
			$table->decimal('subtotal_invoiced', 12, 4)->nullable();
			$table->decimal('subtotal_refunded', 12, 4)->nullable();
			$table->decimal('tax_amount', 12, 4)->nullable();
			$table->decimal('tax_canceled', 12, 4)->nullable();
			$table->decimal('tax_invoiced', 12, 4)->nullable();
			$table->decimal('tax_refunded', 12, 4)->nullable();
			$table->decimal('total_canceled', 12, 4)->nullable();
			$table->decimal('total_invoiced', 12, 4)->nullable();
			$table->decimal('total_offline_refunded', 12, 4)->nullable();
			$table->decimal('total_online_refunded', 12, 4)->nullable();
			$table->decimal('total_paid', 12, 4)->nullable();
			$table->decimal('total_qty_ordered', 12, 4)->nullable();
			$table->decimal('total_refunded', 12, 4)->nullable();
			$table->smallInteger('can_ship_partially')->unsigned()->nullable();
			$table->smallInteger('can_ship_partially_item')->unsigned()->nullable();
			$table->smallInteger('customer_is_guest')->unsigned()->nullable();
			$table->smallInteger('customer_note_notify')->unsigned()->nullable();
			$table->integer('billing_address_id')->nullable();
			$table->smallInteger('customer_group_id')->nullable();
			$table->integer('edit_increment')->nullable();
			$table->smallInteger('email_sent')->unsigned()->nullable();
			$table->smallInteger('forced_shipment_with_invoice')->unsigned()->nullable();
			$table->integer('gift_message_id')->nullable();
			$table->integer('payment_auth_expiration')->nullable();
			$table->integer('paypal_ipn_customer_notified')->nullable();
			$table->integer('quote_address_id')->nullable();
			$table->integer('quote_id')->nullable()->index('IDX_SALES_FLAT_ORDER_QUOTE_ID');
			$table->integer('shipping_address_id')->nullable();
			$table->decimal('adjustment_negative', 12, 4)->nullable();
			$table->decimal('adjustment_positive', 12, 4)->nullable();
			$table->decimal('base_adjustment_negative', 12, 4)->nullable();
			$table->decimal('base_adjustment_positive', 12, 4)->nullable();
			$table->decimal('base_shipping_discount_amount', 12, 4)->nullable();
			$table->decimal('base_subtotal_incl_tax', 12, 4)->nullable();
			$table->decimal('base_total_due', 12, 4)->nullable();
			$table->decimal('payment_authorization_amount', 12, 4)->nullable();
			$table->decimal('shipping_discount_amount', 12, 4)->nullable();
			$table->decimal('subtotal_incl_tax', 12, 4)->nullable();
			$table->decimal('total_due', 12, 4)->nullable();
			$table->decimal('weight', 12, 4)->nullable();
			$table->dateTime('customer_dob')->nullable();
			$table->string('increment_id', 50)->nullable()->unique('UNQ_SALES_FLAT_ORDER_INCREMENT_ID');
			$table->string('applied_rule_ids')->nullable();
			$table->string('base_currency_code', 3)->nullable();
			$table->string('customer_email')->nullable();
			$table->string('customer_firstname')->nullable();
			$table->string('customer_lastname')->nullable();
			$table->string('customer_middlename')->nullable();
			$table->string('customer_prefix')->nullable();
			$table->string('customer_suffix')->nullable();
			$table->string('customer_taxvat')->nullable();
			$table->string('discount_description')->nullable();
			$table->string('ext_customer_id')->nullable();
			$table->string('ext_order_id')->nullable()->index('IDX_SALES_FLAT_ORDER_EXT_ORDER_ID');
			$table->string('global_currency_code', 3)->nullable();
			$table->string('hold_before_state')->nullable();
			$table->string('hold_before_status')->nullable();
			$table->string('order_currency_code')->nullable();
			$table->string('original_increment_id', 50)->nullable();
			$table->string('relation_child_id', 32)->nullable();
			$table->string('relation_child_real_id', 32)->nullable();
			$table->string('relation_parent_id', 32)->nullable();
			$table->string('relation_parent_real_id', 32)->nullable();
			$table->string('remote_ip')->nullable();
			$table->string('shipping_method')->nullable();
			$table->string('store_currency_code', 3)->nullable();
			$table->string('store_name')->nullable();
			$table->string('x_forwarded_for')->nullable();
			$table->text('customer_note', 65535)->nullable();
			$table->timestamps();
			$table->smallInteger('total_item_count')->unsigned();
			$table->integer('customer_gender')->nullable();
			$table->decimal('base_custbalance_amount', 12, 4)->nullable();
			$table->integer('currency_base_id')->nullable();
			$table->string('currency_code')->nullable();
			$table->decimal('currency_rate', 12, 4)->nullable();
			$table->decimal('custbalance_amount', 12, 4)->nullable();
			$table->integer('is_hold')->nullable();
			$table->integer('is_multi_payment')->nullable();
			$table->string('real_order_id')->nullable();
			$table->decimal('tax_percent', 12, 4)->nullable();
			$table->text('tracking_numbers', 65535)->nullable();
			$table->decimal('hidden_tax_amount', 12, 4)->nullable();
			$table->decimal('base_hidden_tax_amount', 12, 4)->nullable();
			$table->decimal('shipping_hidden_tax_amount', 12, 4)->nullable();
			$table->decimal('base_shipping_hidden_tax_amnt', 12, 4)->nullable();
			$table->decimal('hidden_tax_invoiced', 12, 4)->nullable();
			$table->decimal('base_hidden_tax_invoiced', 12, 4)->nullable();
			$table->decimal('hidden_tax_refunded', 12, 4)->nullable();
			$table->decimal('base_hidden_tax_refunded', 12, 4)->nullable();
			$table->decimal('shipping_incl_tax', 12, 4)->nullable();
			$table->decimal('base_shipping_incl_tax', 12, 4)->nullable();
			$table->string('coupon_rule_name')->nullable();
			$table->string('rewardpoints_description')->nullable();
			$table->decimal('rewardpoints_quantity', 12, 4)->nullable();
			$table->decimal('base_rewardpoints', 12, 4)->nullable();
			$table->decimal('rewardpoints', 12, 4)->nullable();
			$table->integer('rewardpoints_referrer')->nullable()->default(0);
			$table->integer('rewardpoints_gathered')->nullable()->default(0);
			$table->string('rewardpoints_cart_rule_text')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sales_flat_order');
	}

}
