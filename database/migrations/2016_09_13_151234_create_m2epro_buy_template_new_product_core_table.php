<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproBuyTemplateNewProductCoreTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_buy_template_new_product_core', function(Blueprint $table)
		{
			$table->integer('template_new_product_id')->unsigned()->primary();
			$table->string('seller_sku_custom_attribute')->nullable();
			$table->boolean('gtin_mode')->default(2);
			$table->string('gtin_custom_attribute')->nullable();
			$table->boolean('isbn_mode')->default(0);
			$table->string('isbn_custom_attribute')->nullable();
			$table->boolean('asin_mode')->default(0);
			$table->string('asin_custom_attribute')->nullable();
			$table->string('mfg_name_template');
			$table->boolean('mfg_part_number_mode');
			$table->string('mfg_part_number_custom_value')->nullable();
			$table->string('mfg_part_number_custom_attribute')->nullable();
			$table->boolean('product_set_id_mode')->default(0);
			$table->string('product_set_id_custom_value')->nullable();
			$table->string('product_set_id_custom_attribute')->nullable();
			$table->boolean('title_mode');
			$table->string('title_template');
			$table->boolean('description_mode');
			$table->text('description_template', 65535);
			$table->boolean('main_image_mode');
			$table->string('main_image_attribute');
			$table->boolean('additional_images_mode')->default(0);
			$table->string('additional_images_attribute')->nullable();
			$table->integer('additional_images_limit')->unsigned()->nullable();
			$table->boolean('keywords_mode')->default(0);
			$table->string('keywords_custom_value')->nullable();
			$table->string('keywords_custom_attribute')->nullable();
			$table->boolean('features_mode')->default(0);
			$table->text('features_template', 65535)->nullable();
			$table->boolean('weight_mode')->nullable();
			$table->decimal('weight_custom_value', 10)->unsigned()->nullable();
			$table->string('weight_custom_attribute')->nullable();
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
		Schema::drop('m2epro_buy_template_new_product_core');
	}

}
