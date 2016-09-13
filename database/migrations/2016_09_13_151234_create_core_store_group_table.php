<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCoreStoreGroupTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('core_store_group', function(Blueprint $table)
		{
			$table->smallInteger('group_id', true)->unsigned();
			$table->smallInteger('website_id')->unsigned()->default(0)->index('IDX_CORE_STORE_GROUP_WEBSITE_ID');
			$table->string('name');
			$table->integer('root_category_id')->unsigned()->default(0);
			$table->smallInteger('default_store_id')->unsigned()->default(0)->index('IDX_CORE_STORE_GROUP_DEFAULT_STORE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('core_store_group');
	}

}
