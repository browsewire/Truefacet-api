<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductIndexPriceBundleIdxTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_index_price_bundle_idx', function(Blueprint $table)
		{
			$table->integer('entity_id')->unsigned();
			$table->smallInteger('customer_group_id')->unsigned();
			$table->smallInteger('website_id')->unsigned();
			$table->smallInteger('tax_class_id')->unsigned()->nullable()->default(0);
			$table->smallInteger('price_type')->unsigned();
			$table->decimal('special_price', 12, 4)->nullable();
			$table->decimal('tier_percent', 12, 4)->nullable();
			$table->decimal('orig_price', 12, 4)->nullable();
			$table->decimal('price', 12, 4)->nullable();
			$table->decimal('min_price', 12, 4)->nullable();
			$table->decimal('max_price', 12, 4)->nullable();
			$table->decimal('tier_price', 12, 4)->nullable();
			$table->decimal('base_tier', 12, 4)->nullable();
			$table->decimal('group_price', 12, 4)->nullable();
			$table->decimal('base_group_price', 12, 4)->nullable();
			$table->decimal('group_price_percent', 12, 4)->nullable();
			$table->primary(['entity_id','customer_group_id','website_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_index_price_bundle_idx');
	}

}
