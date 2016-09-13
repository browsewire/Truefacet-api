<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproPlayTemplateSellingFormatTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_play_template_selling_format', function(Blueprint $table)
		{
			$table->integer('template_selling_format_id')->unsigned()->primary();
			$table->boolean('qty_mode');
			$table->integer('qty_custom_value')->unsigned();
			$table->string('qty_custom_attribute');
			$table->integer('qty_percentage')->unsigned()->default(100);
			$table->boolean('qty_max_posted_value_mode');
			$table->integer('qty_max_posted_value')->unsigned()->nullable();
			$table->boolean('price_gbr_mode');
			$table->string('price_gbr_custom_attribute');
			$table->string('price_gbr_coefficient');
			$table->boolean('price_euro_mode');
			$table->string('price_euro_custom_attribute');
			$table->string('price_euro_coefficient');
			$table->boolean('price_variation_mode')->index('price_variation_mode');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_play_template_selling_format');
	}

}
