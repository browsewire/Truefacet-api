<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogCategoryProductIndexTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_category_product_index', function(Blueprint $table)
		{
			$table->integer('category_id')->unsigned()->default(0);
			$table->integer('product_id')->unsigned()->default(0);
			$table->integer('position')->nullable();
			$table->smallInteger('is_parent')->unsigned()->default(0);
			$table->smallInteger('store_id')->unsigned()->default(0);
			$table->smallInteger('visibility')->unsigned()->default(0);
			$table->primary(['category_id','product_id','store_id']);
			$table->index(['store_id','category_id','visibility','is_parent','position'], '15D3C269665C74C2219037D534F4B0DC');
			$table->index(['product_id','store_id','category_id','visibility'], 'IDX_CAT_CTGR_PRD_IDX_PRD_ID_STORE_ID_CTGR_ID_VISIBILITY');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_category_product_index');
	}

}
