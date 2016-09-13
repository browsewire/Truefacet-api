<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogCategoryProductIndexTmpTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_category_product_index_tmp', function(Blueprint $table)
		{
			$table->integer('category_id')->unsigned()->default(0);
			$table->integer('product_id')->unsigned()->default(0);
			$table->integer('position')->default(0);
			$table->smallInteger('is_parent')->unsigned()->default(0);
			$table->smallInteger('store_id')->unsigned()->default(0);
			$table->smallInteger('visibility')->unsigned()->default(0);
			$table->index(['product_id','category_id','store_id'], 'IDX_CAT_CTGR_PRD_IDX_TMP_PRD_ID_CTGR_ID_STORE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_category_product_index_tmp');
	}

}
