<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductSuperLinkTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_super_link', function(Blueprint $table)
		{
			$table->increments('link_id');
			$table->integer('product_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_SUPER_LINK_PRODUCT_ID');
			$table->integer('parent_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_SUPER_LINK_PARENT_ID');
			$table->unique(['product_id','parent_id'], 'UNQ_CATALOG_PRODUCT_SUPER_LINK_PRODUCT_ID_PARENT_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_super_link');
	}

}
