<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayMarketplaceTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_marketplace', function(Blueprint $table)
		{
			$table->integer('marketplace_id')->unsigned()->primary();
			$table->string('currency', 70)->default('USD');
			$table->boolean('is_multi_currency')->default(0)->index('is_multi_currency');
			$table->boolean('is_multivariation')->default(0);
			$table->boolean('is_freight_shipping')->default(0)->index('is_freight_shipping');
			$table->boolean('is_calculated_shipping')->default(0)->index('is_calculated_shipping');
			$table->boolean('is_tax_table')->default(0)->index('is_tax_table');
			$table->boolean('is_vat')->default(0)->index('is_vat');
			$table->boolean('is_stp')->default(0)->index('is_stp');
			$table->boolean('is_stp_advanced')->default(0)->index('is_stp_advanced');
			$table->boolean('is_map')->default(0)->index('is_map');
			$table->boolean('is_local_shipping_rate_table')->default(0)->index('is_local_shipping_rate_table');
			$table->boolean('is_international_shipping_rate_table')->default(0)->index('is_international_shipping_rate_table');
			$table->boolean('is_english_measurement_system')->default(0)->index('is_english_measurement_system');
			$table->boolean('is_metric_measurement_system')->default(0)->index('is_metric_measurement_system');
			$table->boolean('is_cash_on_delivery')->default(0)->index('is_cash_on_delivery');
			$table->boolean('is_global_shipping_program')->default(0);
			$table->boolean('is_charity')->default(0)->index('is_charity');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_ebay_marketplace');
	}

}
