<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductBundleSelectionTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_bundle_selection', function(Blueprint $table)
		{
			$table->increments('selection_id');
			$table->integer('option_id')->unsigned()->index('IDX_CATALOG_PRODUCT_BUNDLE_SELECTION_OPTION_ID');
			$table->integer('parent_product_id')->unsigned();
			$table->integer('product_id')->unsigned()->index('IDX_CATALOG_PRODUCT_BUNDLE_SELECTION_PRODUCT_ID');
			$table->integer('position')->unsigned()->default(0);
			$table->smallInteger('is_default')->unsigned()->default(0);
			$table->smallInteger('selection_price_type')->unsigned()->default(0);
			$table->decimal('selection_price_value', 12, 4)->default(0.0000);
			$table->decimal('selection_qty', 12, 4)->nullable();
			$table->smallInteger('selection_can_change_qty')->default(0);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_bundle_selection');
	}

}
