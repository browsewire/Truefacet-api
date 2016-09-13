<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCmsPageStoreTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('cms_page_store', function(Blueprint $table)
		{
			$table->smallInteger('page_id');
			$table->smallInteger('store_id')->unsigned()->index('IDX_CMS_PAGE_STORE_STORE_ID');
			$table->primary(['page_id','store_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('cms_page_store');
	}

}
