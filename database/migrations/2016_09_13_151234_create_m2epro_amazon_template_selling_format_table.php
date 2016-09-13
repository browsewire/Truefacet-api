<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproAmazonTemplateSellingFormatTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_amazon_template_selling_format', function(Blueprint $table)
		{
			$table->integer('template_selling_format_id')->unsigned()->primary();
			$table->boolean('qty_mode');
			$table->integer('qty_custom_value')->unsigned();
			$table->string('qty_custom_attribute');
			$table->integer('qty_percentage')->unsigned()->default(100);
			$table->boolean('qty_max_posted_value_mode');
			$table->integer('qty_max_posted_value')->unsigned()->nullable();
			$table->boolean('price_mode');
			$table->string('price_custom_attribute');
			$table->string('price_coefficient');
			$table->boolean('sale_price_mode');
			$table->string('sale_price_custom_attribute');
			$table->string('sale_price_coefficient');
			$table->boolean('price_variation_mode')->index('price_variation_mode');
			$table->boolean('sale_price_start_date_mode');
			$table->dateTime('sale_price_start_date_value');
			$table->string('sale_price_start_date_custom_attribute');
			$table->boolean('sale_price_end_date_mode');
			$table->dateTime('sale_price_end_date_value');
			$table->string('sale_price_end_date_custom_attribute');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_amazon_template_selling_format');
	}

}
