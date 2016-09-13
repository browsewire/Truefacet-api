<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductWebsiteTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_website', function(Blueprint $table)
		{
			$table->integer('product_id')->unsigned()->default(0);
			$table->smallInteger('website_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_WEBSITE_WEBSITE_ID');
			$table->primary(['product_id','website_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_website');
	}

}
