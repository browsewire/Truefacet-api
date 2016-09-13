<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproAmazonTemplateNewProductDescriptionTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_amazon_template_new_product_description', function(Blueprint $table)
		{
			$table->integer('template_new_product_id')->unsigned()->primary();
			$table->boolean('title_mode')->default(0);
			$table->string('title_template');
			$table->boolean('brand_mode')->default(0);
			$table->string('brand_template');
			$table->boolean('manufacturer_mode')->default(0);
			$table->string('manufacturer_template');
			$table->boolean('manufacturer_part_number_mode')->default(0);
			$table->string('manufacturer_part_number_custom_value');
			$table->string('manufacturer_part_number_custom_attribute');
			$table->boolean('package_weight_mode')->nullable()->default(0);
			$table->decimal('package_weight_custom_value', 10)->unsigned()->nullable();
			$table->string('package_weight_custom_attribute')->nullable();
			$table->boolean('shipping_weight_mode')->nullable()->default(0);
			$table->decimal('shipping_weight_custom_value', 10)->unsigned()->nullable();
			$table->string('shipping_weight_custom_attribute')->nullable();
			$table->boolean('shipping_weight_unit_of_measure_mode')->nullable()->default(1);
			$table->string('shipping_weight_unit_of_measure_custom_value')->nullable();
			$table->string('shipping_weight_unit_of_measure_custom_attribute')->nullable();
			$table->boolean('package_weight_unit_of_measure_mode')->nullable()->default(1);
			$table->string('package_weight_unit_of_measure_custom_value')->nullable();
			$table->string('package_weight_unit_of_measure_custom_attribute')->nullable();
			$table->boolean('target_audience_mode')->default(0);
			$table->string('target_audience_custom_value');
			$table->string('target_audience_custom_attribute');
			$table->boolean('search_terms_mode')->default(0);
			$table->text('search_terms', 65535);
			$table->boolean('bullet_points_mode')->default(0);
			$table->text('bullet_points', 65535);
			$table->boolean('description_mode')->default(0);
			$table->text('description_template');
			$table->boolean('image_main_mode')->default(0);
			$table->string('image_main_attribute');
			$table->boolean('gallery_images_mode');
			$table->boolean('gallery_images_limit')->default(1);
			$table->string('gallery_images_attribute');
			$table->dateTime('update_date')->nullable();
			$table->dateTime('create_date')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_amazon_template_new_product_description');
	}

}
