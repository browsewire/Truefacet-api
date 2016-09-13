<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductIndexPriceCfgOptAgrTmpTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_index_price_cfg_opt_agr_tmp', function(Blueprint $table)
		{
			$table->integer('parent_id')->unsigned()->default(0);
			$table->integer('child_id')->unsigned()->default(0);
			$table->smallInteger('customer_group_id')->unsigned()->default(0);
			$table->smallInteger('website_id')->unsigned()->default(0);
			$table->decimal('price', 12, 4)->nullable();
			$table->decimal('tier_price', 12, 4)->nullable();
			$table->decimal('group_price', 12, 4)->nullable();
			$table->primary(['parent_id','child_id','customer_group_id','website_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_index_price_cfg_opt_agr_tmp');
	}

}
