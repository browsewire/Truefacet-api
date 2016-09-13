<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductEntityMediaGalleryValueTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_entity_media_gallery_value', function(Blueprint $table)
		{
			$table->integer('value_id')->unsigned()->default(0);
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_CATALOG_PRODUCT_ENTITY_MEDIA_GALLERY_VALUE_STORE_ID');
			$table->string('label')->nullable();
			$table->integer('position')->unsigned()->nullable();
			$table->smallInteger('disabled')->unsigned()->default(0);
			$table->primary(['value_id','store_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_entity_media_gallery_value');
	}

}
