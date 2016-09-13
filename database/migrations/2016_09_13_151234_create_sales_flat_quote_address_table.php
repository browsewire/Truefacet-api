<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesFlatQuoteAddressTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_flat_quote_address', function(Blueprint $table)
		{
			$table->increments('address_id');
			$table->integer('quote_id')->unsigned()->index('IDX_SALES_FLAT_QUOTE_ADDRESS_QUOTE_ID');
			$table->timestamps();
			$table->integer('customer_id')->unsigned()->nullable();
			$table->smallInteger('save_in_address_book')->nullable()->default(0);
			$table->integer('customer_address_id')->unsigned()->nullable();
			$table->string('address_type')->nullable();
			$table->string('email')->nullable();
			$table->string('prefix', 40)->nullable();
			$table->string('firstname')->nullable();
			$table->string('middlename', 40)->nullable();
			$table->string('lastname')->nullable();
			$table->string('suffix', 40)->nullable();
			$table->string('company')->nullable();
			$table->string('street')->nullable();
			$table->string('city')->nullable();
			$table->string('region')->nullable();
			$table->integer('region_id')->unsigned()->nullable();
			$table->string('postcode')->nullable();
			$table->string('country_id')->nullable();
			$table->string('telephone')->nullable();
			$table->string('fax')->nullable();
			$table->smallInteger('same_as_billing')->unsigned();
			$table->smallInteger('free_shipping')->unsigned();
			$table->smallInteger('collect_shipping_rates')->unsigned();
			$table->string('shipping_method')->nullable();
			$table->string('shipping_description')->nullable();
			$table->decimal('weight', 12, 4)->default(0.0000);
			$table->decimal('subtotal', 12, 4)->default(0.0000);
			$table->decimal('base_subtotal', 12, 4)->default(0.0000);
			$table->decimal('subtotal_with_discount', 12, 4)->default(0.0000);
			$table->decimal('base_subtotal_with_discount', 12, 4)->default(0.0000);
			$table->decimal('tax_amount', 12, 4)->default(0.0000);
			$table->decimal('base_tax_amount', 12, 4)->default(0.0000);
			$table->decimal('shipping_amount', 12, 4)->default(0.0000);
			$table->decimal('base_shipping_amount', 12, 4)->default(0.0000);
			$table->decimal('shipping_tax_amount', 12, 4)->nullable();
			$table->decimal('base_shipping_tax_amount', 12, 4)->nullable();
			$table->decimal('discount_amount', 12, 4)->default(0.0000);
			$table->decimal('base_discount_amount', 12, 4)->default(0.0000);
			$table->decimal('grand_total', 12, 4)->default(0.0000);
			$table->decimal('base_grand_total', 12, 4)->default(0.0000);
			$table->text('customer_notes', 65535)->nullable();
			$table->text('applied_taxes', 65535)->nullable();
			$table->integer('gift_message_id')->nullable();
			$table->decimal('shipping_discount_amount', 12, 4)->nullable();
			$table->decimal('base_shipping_discount_amount', 12, 4)->nullable();
			$table->decimal('subtotal_incl_tax', 12, 4)->nullable();
			$table->decimal('base_subtotal_total_incl_tax', 12, 4)->nullable();
			$table->string('discount_description')->nullable();
			$table->decimal('hidden_tax_amount', 12, 4)->nullable();
			$table->decimal('base_hidden_tax_amount', 12, 4)->nullable();
			$table->decimal('shipping_hidden_tax_amount', 12, 4)->nullable();
			$table->decimal('base_shipping_hidden_tax_amnt', 12, 4)->nullable();
			$table->decimal('shipping_incl_tax', 12, 4)->nullable();
			$table->decimal('base_shipping_incl_tax', 12, 4)->nullable();
			$table->text('vat_id', 65535)->nullable();
			$table->smallInteger('vat_is_valid')->nullable();
			$table->text('vat_request_id', 65535)->nullable();
			$table->text('vat_request_date', 65535)->nullable();
			$table->smallInteger('vat_request_success')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sales_flat_quote_address');
	}

}
