<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayTemplateSellingFormatTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_template_selling_format', function(Blueprint $table)
		{
			$table->integer('template_selling_format_id')->unsigned()->primary();
			$table->boolean('is_custom_template')->default(1)->index('is_custom_template');
			$table->boolean('listing_type');
			$table->string('listing_type_attribute');
			$table->boolean('listing_is_private');
			$table->boolean('duration_mode');
			$table->string('duration_attribute');
			$table->boolean('out_of_stock_control')->default(0);
			$table->boolean('qty_mode');
			$table->integer('qty_custom_value')->unsigned();
			$table->string('qty_custom_attribute');
			$table->integer('qty_percentage')->unsigned()->default(100);
			$table->boolean('qty_max_posted_value_mode');
			$table->integer('qty_max_posted_value')->unsigned()->nullable();
			$table->float('vat_percent', 10, 0)->unsigned()->default(0);
			$table->boolean('tax_table_mode')->default(0);
			$table->boolean('tax_category_mode')->default(0);
			$table->string('tax_category_value');
			$table->string('tax_category_attribute');
			$table->boolean('price_increase_vat_percent')->default(0);
			$table->boolean('price_variation_mode');
			$table->boolean('start_price_mode');
			$table->string('start_price_coefficient');
			$table->string('start_price_custom_attribute');
			$table->boolean('reserve_price_mode');
			$table->string('reserve_price_coefficient');
			$table->string('reserve_price_custom_attribute');
			$table->boolean('buyitnow_price_mode');
			$table->string('buyitnow_price_coefficient');
			$table->string('buyitnow_price_custom_attribute');
			$table->boolean('price_discount_stp_mode');
			$table->string('price_discount_stp_attribute');
			$table->boolean('price_discount_stp_type');
			$table->boolean('price_discount_map_mode');
			$table->string('price_discount_map_attribute');
			$table->boolean('price_discount_map_exposure_type');
			$table->boolean('best_offer_mode');
			$table->boolean('best_offer_accept_mode');
			$table->string('best_offer_accept_value');
			$table->string('best_offer_accept_attribute');
			$table->boolean('best_offer_reject_mode');
			$table->string('best_offer_reject_value');
			$table->string('best_offer_reject_attribute');
			$table->string('charity')->nullable();
			$table->boolean('ignore_variations')->default(0);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_ebay_template_selling_format');
	}

}
