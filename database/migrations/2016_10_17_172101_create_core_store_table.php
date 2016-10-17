<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCoreStoreTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('core_store', function(Blueprint $table)
		{
			$table->smallInteger('store_id', true)->unsigned();
			$table->string('code', 32)->nullable()->unique('UNQ_CORE_STORE_CODE');
			$table->smallInteger('website_id')->unsigned()->default(0)->index('IDX_CORE_STORE_WEBSITE_ID');
			$table->smallInteger('group_id')->unsigned()->default(0)->index('IDX_CORE_STORE_GROUP_ID');
			$table->string('name');
			$table->smallInteger('sort_order')->unsigned()->default(0);
			$table->smallInteger('is_active')->unsigned()->default(0);
			$table->index(['is_active','sort_order'], 'IDX_CORE_STORE_IS_ACTIVE_SORT_ORDER');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('core_store');
	}

}
