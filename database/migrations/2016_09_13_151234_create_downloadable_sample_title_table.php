<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateDownloadableSampleTitleTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('downloadable_sample_title', function(Blueprint $table)
		{
			$table->increments('title_id');
			$table->integer('sample_id')->unsigned()->default(0)->index('IDX_DOWNLOADABLE_SAMPLE_TITLE_SAMPLE_ID');
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_DOWNLOADABLE_SAMPLE_TITLE_STORE_ID');
			$table->string('title')->nullable();
			$table->unique(['sample_id','store_id'], 'UNQ_DOWNLOADABLE_SAMPLE_TITLE_SAMPLE_ID_STORE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('downloadable_sample_title');
	}

}
