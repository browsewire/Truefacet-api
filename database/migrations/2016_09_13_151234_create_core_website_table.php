<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCoreWebsiteTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('core_website', function(Blueprint $table)
		{
			$table->smallInteger('website_id', true)->unsigned();
			$table->string('code', 32)->nullable()->unique('UNQ_CORE_WEBSITE_CODE');
			$table->string('name', 64)->nullable();
			$table->smallInteger('sort_order')->unsigned()->default(0)->index('IDX_CORE_WEBSITE_SORT_ORDER');
			$table->smallInteger('default_group_id')->unsigned()->default(0)->index('IDX_CORE_WEBSITE_DEFAULT_GROUP_ID');
			$table->smallInteger('is_default')->unsigned()->nullable()->default(0);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('core_website');
	}

}
