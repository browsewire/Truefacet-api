<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogEavAttributeTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_eav_attribute', function(Blueprint $table)
		{
			$table->smallInteger('attribute_id')->unsigned()->default(0)->primary();
			$table->string('frontend_input_renderer')->nullable();
			$table->smallInteger('is_global')->unsigned()->default(1);
			$table->smallInteger('is_visible')->unsigned()->default(1);
			$table->smallInteger('is_searchable')->unsigned()->default(0);
			$table->boolean('search_weight')->default(1);
			$table->smallInteger('is_filterable')->unsigned()->default(0);
			$table->smallInteger('is_comparable')->unsigned()->default(0);
			$table->smallInteger('is_visible_on_front')->unsigned()->default(0);
			$table->smallInteger('is_html_allowed_on_front')->unsigned()->default(0);
			$table->smallInteger('is_used_for_price_rules')->unsigned()->default(0);
			$table->smallInteger('is_filterable_in_search')->unsigned()->default(0);
			$table->smallInteger('used_in_product_listing')->unsigned()->default(0)->index('IDX_CATALOG_EAV_ATTRIBUTE_USED_IN_PRODUCT_LISTING');
			$table->smallInteger('used_for_sort_by')->unsigned()->default(0)->index('IDX_CATALOG_EAV_ATTRIBUTE_USED_FOR_SORT_BY');
			$table->smallInteger('is_configurable')->unsigned()->default(1);
			$table->string('apply_to')->nullable();
			$table->smallInteger('is_visible_in_advanced_search')->unsigned()->default(0);
			$table->integer('position')->default(0);
			$table->smallInteger('is_wysiwyg_enabled')->unsigned()->default(0);
			$table->smallInteger('is_used_for_promo_rules')->unsigned()->default(0);
			$table->boolean('is_used_in_autocomplete')->default(0);
			$table->boolean('is_snowball_used')->default(1);
			$table->boolean('is_fuzziness_enabled')->default(1);
			$table->float('fuzziness_value', 10, 0)->unsigned()->default(0.75);
			$table->integer('fuzziness_prefix_length')->unsigned()->default(2);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_eav_attribute');
	}

}
