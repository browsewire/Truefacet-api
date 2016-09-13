<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCoreUrlRewriteTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('core_url_rewrite', function(Blueprint $table)
		{
			$table->increments('url_rewrite_id');
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_CORE_URL_REWRITE_STORE_ID');
			$table->integer('category_id')->unsigned()->nullable()->index('FK_CORE_URL_REWRITE_CTGR_ID_CAT_CTGR_ENTT_ENTT_ID');
			$table->integer('product_id')->unsigned()->nullable()->index('FK_CORE_URL_REWRITE_PRODUCT_ID_CATALOG_PRODUCT_ENTITY_ENTITY_ID');
			$table->string('id_path')->nullable()->index('IDX_CORE_URL_REWRITE_ID_PATH');
			$table->string('request_path')->nullable();
			$table->string('target_path')->nullable();
			$table->smallInteger('is_system')->unsigned()->nullable()->default(1);
			$table->string('options')->nullable();
			$table->string('description')->nullable();
			$table->unique(['request_path','store_id'], 'UNQ_CORE_URL_REWRITE_REQUEST_PATH_STORE_ID');
			$table->unique(['id_path','is_system','store_id'], 'UNQ_CORE_URL_REWRITE_ID_PATH_IS_SYSTEM_STORE_ID');
			$table->index(['target_path','store_id'], 'IDX_CORE_URL_REWRITE_TARGET_PATH_STORE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('core_url_rewrite');
	}

}
