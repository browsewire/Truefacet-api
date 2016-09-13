<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogProductEntityGalleryTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalog_product_entity_gallery', function(Blueprint $table)
		{
			$table->integer('value_id', true);
			$table->smallInteger('entity_type_id')->unsigned();
			$table->smallInteger('attribute_id')->unsigned()->index('IDX_CATALOG_PRODUCT_ENTITY_GALLERY_ATTRIBUTE_ID');
			$table->smallInteger('store_id')->unsigned()->index('IDX_CATALOG_PRODUCT_ENTITY_GALLERY_STORE_ID');
			$table->integer('entity_id')->unsigned()->index('IDX_CATALOG_PRODUCT_ENTITY_GALLERY_ENTITY_ID');
			$table->integer('position');
			$table->string('value');
			$table->unique(['entity_type_id','entity_id','attribute_id','store_id'], 'UNQ_CAT_PRD_ENTT_GLR_ENTT_TYPE_ID_ENTT_ID_ATTR_ID_STORE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalog_product_entity_gallery');
	}

}
