<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductIndexPriceOptAgrIdxTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_index_price_opt_agr_idx', function(Blueprint $table)
		{
			$table->integer('entity_id')->unsigned()->default(0);
			$table->smallInteger('customer_group_id')->unsigned()->default(0);
			$table->smallInteger('website_id')->unsigned()->default(0);
			$table->integer('option_id')->unsigned()->default(0);
			$table->decimal('min_price', 12, 4)->nullable();
			$table->decimal('max_price', 12, 4)->nullable();
			$table->decimal('tier_price', 12, 4)->nullable();
			$table->decimal('group_price', 12, 4)->nullable();
			$table->primary(['entity_id','customer_group_id','website_id','option_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_index_price_opt_agr_idx');
	}

}
