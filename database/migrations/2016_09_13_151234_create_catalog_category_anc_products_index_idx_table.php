<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogCategoryAncProductsIndexIdxTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_category_anc_products_index_idx', function(Blueprint $table)
		{
			$table->integer('category_id')->unsigned()->default(0);
			$table->integer('product_id')->unsigned()->default(0);
			$table->integer('position')->unsigned()->nullable();
			$table->index(['category_id','product_id','position'], 'IDX_CAT_CTGR_ANC_PRDS_IDX_IDX_CTGR_ID_PRD_ID_POSITION');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_category_anc_products_index_idx');
	}

}
