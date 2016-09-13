<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayTemplateDescriptionTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_template_description', function(Blueprint $table)
		{
			$table->increments('id');
			$table->string('title')->index('title');
			$table->boolean('is_custom_template')->default(1)->index('is_custom_template');
			$table->boolean('title_mode')->default(0);
			$table->string('title_template');
			$table->boolean('subtitle_mode')->default(0);
			$table->string('subtitle_template');
			$table->boolean('description_mode')->default(0);
			$table->text('description_template');
			$table->boolean('condition_mode')->default(0);
			$table->integer('condition_value')->unsigned()->default(0);
			$table->string('condition_attribute');
			$table->boolean('condition_note_mode')->default(0);
			$table->text('condition_note_template', 65535);
			$table->text('product_details', 65535)->nullable();
			$table->boolean('cut_long_titles')->default(0);
			$table->string('hit_counter');
			$table->boolean('editor_type')->default(0);
			$table->string('enhancement');
			$table->boolean('gallery_type')->default(4);
			$table->boolean('image_main_mode')->default(0);
			$table->string('image_main_attribute');
			$table->boolean('gallery_images_mode')->default(0);
			$table->boolean('gallery_images_limit')->default(1);
			$table->string('gallery_images_attribute');
			$table->string('default_image_url')->nullable();
			$table->string('variation_configurable_images');
			$table->boolean('use_supersize_images')->default(0);
			$table->boolean('watermark_mode')->default(0);
			$table->binary('watermark_image')->nullable();
			$table->text('watermark_settings', 65535)->nullable();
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
		Schema::drop('m2epro_ebay_template_description');
	}

}
