<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesFlatQuoteTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_flat_quote', function(Blueprint $table)
		{
			$table->increments('entity_id');
			$table->smallInteger('store_id')->unsigned()->index('IDX_SALES_FLAT_QUOTE_STORE_ID');
			$table->timestamps();
			$table->dateTime('converted_at')->nullable();
			$table->smallInteger('is_active')->unsigned()->nullable()->default(1);
			$table->smallInteger('is_virtual')->unsigned()->nullable()->default(0);
			$table->smallInteger('is_multi_shipping')->unsigned()->nullable()->default(0);
			$table->integer('items_count')->unsigned()->nullable()->default(0);
			$table->decimal('items_qty', 12, 4)->nullable()->default(0.0000);
			$table->integer('orig_order_id')->unsigned()->nullable()->default(0);
			$table->decimal('store_to_base_rate', 12, 4)->nullable()->default(0.0000);
			$table->decimal('store_to_quote_rate', 12, 4)->nullable()->default(0.0000);
			$table->decimal('base_to_global_rate', 12, 4)->nullable();
			$table->decimal('base_to_quote_rate', 12, 4)->nullable();
			$table->string('global_currency_code')->nullable();
			$table->string('base_currency_code')->nullable();
			$table->string('store_currency_code')->nullable();
			$table->string('quote_currency_code')->nullable();
			$table->decimal('grand_total', 12, 4)->nullable()->default(0.0000);
			$table->decimal('base_grand_total', 12, 4)->nullable()->default(0.0000);
			$table->string('checkout_method')->nullable();
			$table->integer('customer_id')->unsigned()->nullable()->default(0);
			$table->integer('customer_tax_class_id')->unsigned()->nullable()->default(0);
			$table->integer('customer_group_id')->unsigned()->nullable()->default(0);
			$table->string('customer_email')->nullable();
			$table->string('customer_prefix', 40)->nullable();
			$table->string('customer_firstname')->nullable();
			$table->string('customer_middlename', 40)->nullable();
			$table->string('customer_lastname')->nullable();
			$table->string('customer_suffix', 40)->nullable();
			$table->dateTime('customer_dob')->nullable();
			$table->string('customer_note')->nullable();
			$table->smallInteger('customer_note_notify')->unsigned()->nullable()->default(1);
			$table->smallInteger('customer_is_guest')->unsigned()->nullable()->default(0);
			$table->string('customer_taxvat')->nullable();
			$table->string('remote_ip', 32)->nullable();
			$table->string('applied_rule_ids')->nullable();
			$table->string('reserved_order_id', 64)->nullable();
			$table->string('password_hash')->nullable();
			$table->string('coupon_code')->nullable();
			$table->decimal('subtotal', 12, 4)->nullable();
			$table->decimal('base_subtotal', 12, 4)->nullable();
			$table->decimal('subtotal_with_discount', 12, 4)->nullable();
			$table->decimal('base_subtotal_with_discount', 12, 4)->nullable();
			$table->integer('gift_message_id')->nullable();
			$table->integer('is_changed')->unsigned()->nullable();
			$table->smallInteger('trigger_recollect');
			$table->text('ext_shipping_info', 65535)->nullable();
			$table->string('customer_gender')->nullable();
			$table->smallInteger('is_persistent')->unsigned()->nullable()->default(0);
			$table->string('rewardpoints_description')->nullable();
			$table->decimal('rewardpoints_quantity', 12, 4)->nullable();
			$table->decimal('base_rewardpoints', 12, 4)->nullable();
			$table->decimal('rewardpoints', 12, 4)->nullable();
			$table->integer('rewardpoints_referrer')->nullable()->default(0);
			$table->integer('rewardpoints_gathered')->nullable()->default(0);
			$table->string('rewardpoints_cart_rule_text')->nullable();
			$table->index(['customer_id','store_id','is_active'], 'IDX_SALES_FLAT_QUOTE_CUSTOMER_ID_STORE_ID_IS_ACTIVE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sales_flat_quote');
	}

}
