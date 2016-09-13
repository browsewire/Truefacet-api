<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesFlatOrderAddressTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_flat_order_address', function(Blueprint $table)
		{
			$table->increments('entity_id');
			$table->integer('parent_id')->unsigned()->nullable()->index('IDX_SALES_FLAT_ORDER_ADDRESS_PARENT_ID');
			$table->integer('customer_address_id')->nullable();
			$table->integer('quote_address_id')->nullable();
			$table->integer('region_id')->nullable();
			$table->integer('customer_id')->nullable();
			$table->string('fax')->nullable();
			$table->string('region')->nullable();
			$table->string('postcode')->nullable();
			$table->string('lastname')->nullable();
			$table->string('street')->nullable();
			$table->string('city')->nullable();
			$table->string('email')->nullable();
			$table->string('telephone')->nullable();
			$table->string('country_id', 2)->nullable();
			$table->string('firstname')->nullable();
			$table->string('address_type')->nullable();
			$table->string('prefix')->nullable();
			$table->string('middlename')->nullable();
			$table->string('suffix')->nullable();
			$table->string('company')->nullable();
			$table->integer('address_id')->nullable();
			$table->integer('gift_message_id')->nullable();
			$table->string('tax_id')->nullable();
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
		Schema::drop('sales_flat_order_address');
	}

}
