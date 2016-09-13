<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCmsBlockStoreTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('cms_block_store', function(Blueprint $table)
		{
			$table->smallInteger('block_id');
			$table->smallInteger('store_id')->unsigned()->index('IDX_CMS_BLOCK_STORE_STORE_ID');
			$table->primary(['block_id','store_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('cms_block_store');
	}

}
