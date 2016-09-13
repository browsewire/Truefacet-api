<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductFlat2Table extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_flat_2', function(Blueprint $table)
		{
			$table->integer('entity_id')->unsigned()->primary();
			$table->smallInteger('attribute_set_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_FLAT_2_ATTRIBUTE_SET_ID');
			$table->string('type_id', 32)->default('simple')->index('IDX_CATALOG_PRODUCT_FLAT_2_TYPE_ID');
			$table->text('activation_information', 65535)->nullable();
			$table->integer('color')->nullable();
			$table->string('color_value')->nullable();
			$table->integer('computer_manufacturers')->nullable();
			$table->string('computer_manufacturers_value')->nullable();
			$table->integer('contrast_ratio')->nullable();
			$table->string('contrast_ratio_value')->nullable();
			$table->decimal('cost', 12, 4)->nullable();
			$table->text('country_orgin', 65535)->nullable();
			$table->integer('cpu_speed')->nullable();
			$table->string('cpu_speed_value')->nullable();
			$table->timestamps();
			$table->dateTime('custom_design_from')->nullable();
			$table->dateTime('custom_design_to')->nullable();
			$table->text('custom_layout_update', 65535)->nullable();
			$table->text('description', 65535)->nullable();
			$table->text('dimension', 65535)->nullable();
			$table->smallInteger('enable_googlecheckout')->nullable();
			$table->text('finish', 65535)->nullable();
			$table->string('gallery')->nullable();
			$table->integer('gender')->nullable();
			$table->string('gender_value')->nullable();
			$table->smallInteger('gift_message_available')->nullable();
			$table->string('harddrive_speed')->nullable();
			$table->text('hardrive', 65535)->nullable();
			$table->smallInteger('has_options')->default(0);
			$table->string('image')->nullable();
			$table->string('image_label')->nullable();
			$table->text('in_depth', 65535)->nullable();
			$table->smallInteger('is_recurring')->nullable();
			$table->integer('links_exist')->nullable();
			$table->integer('links_purchased_separately')->nullable();
			$table->string('links_title')->nullable();
			$table->integer('manufacturer')->nullable();
			$table->string('manufacturer_value')->nullable();
			$table->string('max_resolution')->nullable();
			$table->string('media_gallery')->nullable();
			$table->integer('megapixels')->nullable();
			$table->string('megapixels_value')->nullable();
			$table->text('memory', 65535)->nullable();
			$table->string('meta_description')->nullable();
			$table->text('meta_keyword', 65535)->nullable();
			$table->string('meta_title')->nullable();
			$table->decimal('minimal_price', 12, 4)->nullable();
			$table->text('model', 65535)->nullable();
			$table->decimal('msrp', 12, 4)->nullable();
			$table->string('msrp_display_actual_price_type')->nullable();
			$table->smallInteger('msrp_enabled')->nullable();
			$table->string('name')->nullable()->index('IDX_CATALOG_PRODUCT_FLAT_2_NAME');
			$table->dateTime('news_from_date')->nullable();
			$table->dateTime('news_to_date')->nullable();
			$table->integer('old_id')->nullable();
			$table->decimal('price', 12, 4)->nullable()->index('IDX_CATALOG_PRODUCT_FLAT_2_PRICE');
			$table->integer('price_type')->nullable();
			$table->integer('price_view')->nullable();
			$table->text('processor', 65535)->nullable();
			$table->string('ram_size')->nullable();
			$table->text('recurring_profile', 65535)->nullable();
			$table->smallInteger('required_options')->unsigned()->default(0);
			$table->string('response_time')->nullable();
			$table->integer('room')->nullable();
			$table->string('room_value')->nullable();
			$table->string('samples_title')->nullable();
			$table->text('screensize', 65535)->nullable();
			$table->text('shape', 65535)->nullable();
			$table->integer('shipment_type')->nullable();
			$table->integer('shirt_size')->nullable();
			$table->string('shirt_size_value')->nullable();
			$table->integer('shoe_size')->nullable();
			$table->string('shoe_size_value')->nullable();
			$table->integer('shoe_type')->nullable();
			$table->string('shoe_type_value')->nullable();
			$table->text('short_description', 65535)->nullable();
			$table->string('sku', 64)->nullable();
			$table->integer('sku_type')->nullable();
			$table->string('small_image')->nullable();
			$table->string('small_image_label')->nullable();
			$table->dateTime('special_from_date')->nullable();
			$table->decimal('special_price', 12, 4)->nullable();
			$table->dateTime('special_to_date')->nullable();
			$table->integer('tax_class_id')->unsigned()->nullable();
			$table->string('thumbnail')->nullable();
			$table->string('thumbnail_label')->nullable();
			$table->string('url_key')->nullable();
			$table->string('url_path')->nullable();
			$table->smallInteger('visibility')->unsigned()->nullable();
			$table->decimal('weight', 12, 4)->nullable();
			$table->integer('weight_type')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_flat_2');
	}

}
