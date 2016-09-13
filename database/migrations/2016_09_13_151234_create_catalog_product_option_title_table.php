<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductOptionTitleTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_option_title', function(Blueprint $table)
		{
			$table->increments('option_title_id');
			$table->integer('option_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_OPTION_TITLE_OPTION_ID');
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_OPTION_TITLE_STORE_ID');
			$table->string('title');
			$table->unique(['option_id','store_id'], 'UNQ_CATALOG_PRODUCT_OPTION_TITLE_OPTION_ID_STORE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_option_title');
	}

}
