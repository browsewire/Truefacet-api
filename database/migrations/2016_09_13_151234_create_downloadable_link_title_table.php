<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateDownloadableLinkTitleTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('downloadable_link_title', function(Blueprint $table)
		{
			$table->increments('title_id');
			$table->integer('link_id')->unsigned()->default(0)->index('IDX_DOWNLOADABLE_LINK_TITLE_LINK_ID');
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_DOWNLOADABLE_LINK_TITLE_STORE_ID');
			$table->string('title')->nullable();
			$table->unique(['link_id','store_id'], 'UNQ_DOWNLOADABLE_LINK_TITLE_LINK_ID_STORE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('downloadable_link_title');
	}

}
