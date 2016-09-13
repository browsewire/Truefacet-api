<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductLinkTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_link', function(Blueprint $table)
		{
			$table->increments('link_id');
			$table->integer('product_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_LINK_PRODUCT_ID');
			$table->integer('linked_product_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_LINK_LINKED_PRODUCT_ID');
			$table->smallInteger('link_type_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_LINK_LINK_TYPE_ID');
			$table->unique(['link_type_id','product_id','linked_product_id'], 'UNQ_CAT_PRD_LNK_LNK_TYPE_ID_PRD_ID_LNKED_PRD_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_link');
	}

}
