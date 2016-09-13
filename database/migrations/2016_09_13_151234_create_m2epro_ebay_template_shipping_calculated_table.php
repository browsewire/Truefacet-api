<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayTemplateShippingCalculatedTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_template_shipping_calculated', function(Blueprint $table)
		{
			$table->integer('template_shipping_id')->unsigned()->primary();
			$table->boolean('measurement_system')->default(1);
			$table->boolean('package_size_mode')->default(1);
			$table->string('package_size_value', 500);
			$table->string('package_size_attribute');
			$table->boolean('dimension_mode')->default(0);
			$table->string('dimension_width_value', 500);
			$table->string('dimension_width_attribute');
			$table->string('dimension_length_value', 500);
			$table->string('dimension_length_attribute');
			$table->string('dimension_depth_value', 500);
			$table->string('dimension_depth_attribute');
			$table->boolean('weight_mode')->default(0);
			$table->string('weight_minor', 500);
			$table->string('weight_major', 500);
			$table->string('weight_attribute');
			$table->string('local_handling_cost')->nullable();
			$table->string('international_handling_cost')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_ebay_template_shipping_calculated');
	}

}
