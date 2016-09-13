<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesFlatQuoteShippingRateTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_flat_quote_shipping_rate', function(Blueprint $table)
		{
			$table->increments('rate_id');
			$table->integer('address_id')->unsigned()->index('IDX_SALES_FLAT_QUOTE_SHIPPING_RATE_ADDRESS_ID');
			$table->timestamps();
			$table->string('carrier')->nullable();
			$table->string('carrier_title')->nullable();
			$table->string('code')->nullable();
			$table->string('method')->nullable();
			$table->text('method_description', 65535)->nullable();
			$table->decimal('price', 12, 4)->default(0.0000);
			$table->text('method_title', 65535)->nullable();
			$table->text('error_message', 65535)->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sales_flat_quote_shipping_rate');
	}

}
