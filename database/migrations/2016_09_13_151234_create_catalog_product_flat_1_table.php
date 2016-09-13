<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductFlat1Table extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_flat_1', function(Blueprint $table)
		{
			$table->integer('entity_id')->unsigned()->primary();
			$table->smallInteger('attribute_set_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_FLAT_1_ATTRIBUTE_SET_ID');
			$table->string('type_id', 32)->default('simple')->index('IDX_CATALOG_PRODUCT_FLAT_1_TYPE_ID');
			$table->decimal('cost', 12, 4)->nullable();
			$table->timestamps();
			$table->dateTime('custom_design_from')->nullable();
			$table->dateTime('custom_design_to')->nullable();
			$table->text('custom_layout_update', 65535)->nullable();
			$table->text('description', 65535)->nullable();
			$table->smallInteger('enable_googlecheckout')->nullable();
			$table->string('gallery')->nullable();
			$table->smallInteger('gift_message_available')->nullable();
			$table->smallInteger('has_options')->default(0);
			$table->string('image')->nullable();
			$table->string('image_label')->nullable();
			$table->smallInteger('is_recurring')->nullable();
			$table->integer('links_exist')->nullable();
			$table->integer('links_purchased_separately')->nullable();
			$table->string('links_title')->nullable();
			$table->integer('manufacturer')->nullable();
			$table->string('manufacturer_value')->nullable();
			$table->string('media_gallery')->nullable();
			$table->string('meta_description')->nullable();
			$table->text('meta_keyword', 65535)->nullable();
			$table->string('meta_title')->nullable();
			$table->decimal('minimal_price', 12, 4)->nullable();
			$table->decimal('msrp', 12, 4)->nullable();
			$table->string('msrp_display_actual_price_type')->nullable();
			$table->smallInteger('msrp_enabled')->nullable();
			$table->string('name')->nullable()->index('IDX_CATALOG_PRODUCT_FLAT_1_NAME');
			$table->dateTime('news_from_date')->nullable();
			$table->dateTime('news_to_date')->nullable();
			$table->integer('old_id')->nullable();
			$table->decimal('price', 12, 4)->nullable()->index('IDX_CATALOG_PRODUCT_FLAT_1_PRICE');
			$table->integer('price_type')->nullable();
			$table->integer('price_view')->nullable();
			$table->text('recurring_profile', 65535)->nullable();
			$table->smallInteger('required_options')->unsigned()->default(0);
			$table->string('samples_title')->nullable();
			$table->integer('shipment_type')->nullable();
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
			$table->text('app_description', 65535)->nullable();
			$table->string('app_name')->nullable();
			$table->string('app_specialist_in')->nullable();
			$table->integer('condition_scale')->nullable();
			$table->string('condition_scale_value')->nullable();
			$table->string('handbags_fabric_type')->nullable();
			$table->integer('handbag_brand')->nullable();
			$table->string('handbag_brand_value')->nullable();
			$table->string('handbag_length')->nullable();
			$table->integer('handbag_type')->nullable();
			$table->string('handbag_type_value')->nullable();
			$table->string('handbag_width')->nullable();
			$table->integer('jewelry_brand')->nullable();
			$table->string('jewelry_brand_value')->nullable();
			$table->string('jewelry_length')->nullable();
			$table->integer('jewelry_material_type')->nullable();
			$table->string('jewelry_material_type_value')->nullable();
			$table->string('jewelry_width')->nullable();
			$table->string('ring_size')->nullable();
			$table->integer('watch_brand')->nullable();
			$table->string('watch_brand_value')->nullable();
			$table->integer('watch_material_type')->nullable();
			$table->string('watch_material_type_value')->nullable();
			$table->integer('watch_type')->nullable();
			$table->string('watch_type_value')->nullable();
			$table->decimal('rating_filter', 12, 4)->nullable()->index('IDX_CATALOG_PRODUCT_FLAT_1_RATING_FILTER');
			$table->string('color')->nullable();
			$table->integer('condition')->nullable();
			$table->string('condition_value')->nullable();
			$table->smallInteger('reward_no_discount')->nullable();
			$table->text('reward_points', 65535)->nullable();
			$table->integer('case_diameter')->nullable();
			$table->string('case_diameter_value')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_flat_1');
	}

}
