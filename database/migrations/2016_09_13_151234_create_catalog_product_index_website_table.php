<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductIndexWebsiteTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_index_website', function(Blueprint $table)
		{
			$table->smallInteger('website_id')->unsigned()->default(0)->primary();
			$table->date('website_date')->nullable()->index('IDX_CATALOG_PRODUCT_INDEX_WEBSITE_WEBSITE_DATE');
			$table->float('rate', 10, 0)->nullable()->default(1);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_index_website');
	}

}
