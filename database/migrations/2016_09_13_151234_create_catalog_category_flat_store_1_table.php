<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogCategoryFlatStore1Table extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_category_flat_store_1', function(Blueprint $table)
		{
			$table->integer('entity_id')->unsigned()->primary();
			$table->integer('parent_id')->unsigned()->default(0);
			$table->timestamps();
			$table->string('path')->default('')->index('IDX_CATALOG_CATEGORY_FLAT_STORE_1_PATH');
			$table->integer('position')->default(0);
			$table->integer('level')->default(0)->index('IDX_CATALOG_CATEGORY_FLAT_STORE_1_LEVEL');
			$table->integer('children_count')->default(0);
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_CATALOG_CATEGORY_FLAT_STORE_1_STORE_ID');
			$table->text('all_children', 65535)->nullable();
			$table->text('available_sort_by', 65535)->nullable();
			$table->text('banner_associated_imageblock', 65535)->nullable();
			$table->text('children', 65535)->nullable();
			$table->integer('custom_apply_to_products')->nullable();
			$table->string('custom_design')->nullable();
			$table->dateTime('custom_design_from')->nullable();
			$table->dateTime('custom_design_to')->nullable();
			$table->text('custom_layout_update', 65535)->nullable();
			$table->integer('custom_use_parent_settings')->nullable();
			$table->string('default_sort_by')->nullable();
			$table->text('description', 65535)->nullable();
			$table->string('display_mode')->nullable();
			$table->text('featured_description', 65535)->nullable();
			$table->string('featured_image')->nullable();
			$table->integer('featured_position')->nullable();
			$table->decimal('filter_price_range', 12, 4)->nullable();
			$table->string('hover_image1')->nullable();
			$table->string('hover_image2')->nullable();
			$table->string('hover_image3')->nullable();
			$table->string('hover_image4')->nullable();
			$table->text('hover_image_href1', 65535)->nullable();
			$table->text('hover_image_href2', 65535)->nullable();
			$table->text('hover_image_href3', 65535)->nullable();
			$table->text('hover_image_href4', 65535)->nullable();
			$table->text('hover_image_name1', 65535)->nullable();
			$table->text('hover_image_name2', 65535)->nullable();
			$table->text('hover_image_name3', 65535)->nullable();
			$table->text('hover_image_name4', 65535)->nullable();
			$table->string('image')->nullable();
			$table->string('image1')->nullable();
			$table->integer('include_in_home_page')->nullable();
			$table->integer('include_in_menu')->nullable();
			$table->integer('is_active')->nullable();
			$table->integer('is_anchor')->nullable();
			$table->integer('landing_page')->nullable();
			$table->text('meta_description', 65535)->nullable();
			$table->text('meta_keywords', 65535)->nullable();
			$table->string('meta_title')->nullable();
			$table->string('name')->nullable();
			$table->string('page_layout')->nullable();
			$table->text('path_in_store', 65535)->nullable();
			$table->text('Starting At', 65535)->nullable();
			$table->string('thumbnail')->nullable();
			$table->text('Up to Discount', 65535)->nullable();
			$table->string('url_key')->nullable();
			$table->string('url_path')->nullable();
			$table->text('virtual_category', 65535)->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_category_flat_store_1');
	}

}
