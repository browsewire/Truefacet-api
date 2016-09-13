<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCoreLayoutLinkTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('core_layout_link', function(Blueprint $table)
		{
			$table->increments('layout_link_id');
			$table->smallInteger('store_id')->unsigned()->default(0);
			$table->string('area', 64)->nullable();
			$table->string('package', 64)->nullable();
			$table->string('theme', 64)->nullable();
			$table->integer('layout_update_id')->unsigned()->default(0)->index('IDX_CORE_LAYOUT_LINK_LAYOUT_UPDATE_ID');
			$table->unique(['store_id','package','theme','layout_update_id'], 'UNQ_CORE_LAYOUT_LINK_STORE_ID_PACKAGE_THEME_LAYOUT_UPDATE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('core_layout_link');
	}

}
