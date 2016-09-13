<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductOptionTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_option', function(Blueprint $table)
		{
			$table->increments('option_id');
			$table->integer('product_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_OPTION_PRODUCT_ID');
			$table->string('type', 50);
			$table->smallInteger('is_require')->default(1);
			$table->string('sku', 64)->nullable();
			$table->integer('max_characters')->unsigned()->nullable();
			$table->string('file_extension', 50)->nullable();
			$table->smallInteger('image_size_x')->unsigned()->nullable();
			$table->smallInteger('image_size_y')->unsigned()->nullable();
			$table->integer('sort_order')->unsigned()->default(0);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_option');
	}

}
