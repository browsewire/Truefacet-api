<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductOptionTypeTitleTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_option_type_title', function(Blueprint $table)
		{
			$table->increments('option_type_title_id');
			$table->integer('option_type_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_OPTION_TYPE_TITLE_OPTION_TYPE_ID');
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_OPTION_TYPE_TITLE_STORE_ID');
			$table->string('title');
			$table->unique(['option_type_id','store_id'], 'UNQ_CATALOG_PRODUCT_OPTION_TYPE_TITLE_OPTION_TYPE_ID_STORE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_option_type_title');
	}

}
