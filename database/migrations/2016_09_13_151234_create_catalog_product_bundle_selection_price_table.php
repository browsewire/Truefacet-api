<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductBundleSelectionPriceTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_bundle_selection_price', function(Blueprint $table)
		{
			$table->integer('selection_id')->unsigned();
			$table->smallInteger('website_id')->unsigned()->index('IDX_CATALOG_PRODUCT_BUNDLE_SELECTION_PRICE_WEBSITE_ID');
			$table->smallInteger('selection_price_type')->unsigned()->default(0);
			$table->decimal('selection_price_value', 12, 4)->default(0.0000);
			$table->primary(['selection_id','website_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_bundle_selection_price');
	}

}
