<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogCategoryProductIndexEnblTmpTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_category_product_index_enbl_tmp', function(Blueprint $table)
		{
			$table->integer('product_id')->unsigned()->default(0);
			$table->integer('visibility')->unsigned()->default(0);
			$table->index(['product_id','visibility'], 'IDX_CAT_CTGR_PRD_IDX_ENBL_TMP_PRD_ID_VISIBILITY');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_category_product_index_enbl_tmp');
	}

}
