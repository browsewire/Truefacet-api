<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesFlatInvoiceTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_flat_invoice', function(Blueprint $table)
		{
			$table->increments('entity_id');
			$table->smallInteger('store_id')->unsigned()->nullable()->index('IDX_SALES_FLAT_INVOICE_STORE_ID');
			$table->decimal('base_grand_total', 12, 4)->nullable();
			$table->decimal('shipping_tax_amount', 12, 4)->nullable();
			$table->decimal('tax_amount', 12, 4)->nullable();
			$table->decimal('base_tax_amount', 12, 4)->nullable();
			$table->decimal('store_to_order_rate', 12, 4)->nullable();
			$table->decimal('base_shipping_tax_amount', 12, 4)->nullable();
			$table->decimal('base_discount_amount', 12, 4)->nullable();
			$table->decimal('base_to_order_rate', 12, 4)->nullable();
			$table->decimal('grand_total', 12, 4)->nullable()->index('IDX_SALES_FLAT_INVOICE_GRAND_TOTAL');
			$table->decimal('shipping_amount', 12, 4)->nullable();
			$table->decimal('subtotal_incl_tax', 12, 4)->nullable();
			$table->decimal('base_subtotal_incl_tax', 12, 4)->nullable();
			$table->decimal('store_to_base_rate', 12, 4)->nullable();
			$table->decimal('base_shipping_amount', 12, 4)->nullable();
			$table->decimal('total_qty', 12, 4)->nullable();
			$table->decimal('base_to_global_rate', 12, 4)->nullable();
			$table->decimal('subtotal', 12, 4)->nullable();
			$table->decimal('base_subtotal', 12, 4)->nullable();
			$table->decimal('discount_amount', 12, 4)->nullable();
			$table->integer('billing_address_id')->nullable();
			$table->smallInteger('is_used_for_refund')->unsigned()->nullable();
			$table->integer('order_id')->unsigned()->index('IDX_SALES_FLAT_INVOICE_ORDER_ID');
			$table->smallInteger('email_sent')->unsigned()->nullable();
			$table->smallInteger('can_void_flag')->unsigned()->nullable();
			$table->integer('state')->nullable()->index('IDX_SALES_FLAT_INVOICE_STATE');
			$table->integer('shipping_address_id')->nullable();
			$table->string('cybersource_token')->nullable();
			$table->string('store_currency_code', 3)->nullable();
			$table->string('transaction_id')->nullable();
			$table->string('order_currency_code', 3)->nullable();
			$table->string('base_currency_code', 3)->nullable();
			$table->string('global_currency_code', 3)->nullable();
			$table->string('increment_id', 50)->nullable()->unique('UNQ_SALES_FLAT_INVOICE_INCREMENT_ID');
			$table->timestamps();
			$table->integer('customer_id')->nullable();
			$table->integer('invoice_status_id')->nullable();
			$table->integer('invoice_type')->nullable();
			$table->integer('is_virtual')->nullable();
			$table->string('real_order_id')->nullable();
			$table->decimal('total_due', 12, 4)->nullable();
			$table->decimal('total_paid', 12, 4)->nullable();
			$table->decimal('hidden_tax_amount', 12, 4)->nullable();
			$table->decimal('base_hidden_tax_amount', 12, 4)->nullable();
			$table->decimal('shipping_hidden_tax_amount', 12, 4)->nullable();
			$table->decimal('base_shipping_hidden_tax_amnt', 12, 4)->nullable();
			$table->decimal('shipping_incl_tax', 12, 4)->nullable();
			$table->decimal('base_shipping_incl_tax', 12, 4)->nullable();
			$table->decimal('base_total_refunded', 12, 4)->nullable();
			$table->string('discount_description')->nullable();
			$table->decimal('rewardpoints_gathered', 12, 4)->nullable()->default(0.0000);
			$table->string('rewardpoints_description')->nullable();
			$table->decimal('rewardpoints_quantity', 12, 4)->nullable();
			$table->decimal('base_rewardpoints', 12, 4)->nullable();
			$table->decimal('rewardpoints', 12, 4)->nullable();
			$table->integer('rewardpoints_referrer')->nullable()->default(0);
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
		Schema::drop('sales_flat_invoice');
	}

}
