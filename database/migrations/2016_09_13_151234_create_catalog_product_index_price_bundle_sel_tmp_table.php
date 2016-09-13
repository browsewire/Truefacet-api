<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductIndexPriceBundleSelTmpTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_index_price_bundle_sel_tmp', function(Blueprint $table)
		{
			$table->integer('entity_id')->unsigned();
			$table->smallInteger('customer_group_id')->unsigned();
			$table->smallInteger('website_id')->unsigned();
			$table->integer('option_id')->unsigned()->default(0);
			$table->integer('selection_id')->unsigned()->default(0);
			$table->smallInteger('group_type')->unsigned()->nullable()->default(0);
			$table->smallInteger('is_required')->unsigned()->nullable()->default(0);
			$table->decimal('price', 12, 4)->nullable();
			$table->decimal('tier_price', 12, 4)->nullable();
			$table->decimal('group_price', 12, 4)->nullable();
			$table->primary(['entity_id','customer_group_id','website_id','option_id','selection_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_index_price_bundle_sel_tmp');
	}

}
