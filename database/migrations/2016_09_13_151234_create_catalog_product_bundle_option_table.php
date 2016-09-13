<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductBundleOptionTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_bundle_option', function(Blueprint $table)
		{
			$table->increments('option_id');
			$table->integer('parent_id')->unsigned()->index('IDX_CATALOG_PRODUCT_BUNDLE_OPTION_PARENT_ID');
			$table->smallInteger('required')->unsigned()->default(0);
			$table->integer('position')->unsigned()->default(0);
			$table->string('type')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_bundle_option');
	}

}
