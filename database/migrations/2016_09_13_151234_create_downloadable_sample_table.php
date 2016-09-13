<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateDownloadableSampleTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('downloadable_sample', function(Blueprint $table)
		{
			$table->increments('sample_id');
			$table->integer('product_id')->unsigned()->default(0)->index('IDX_DOWNLOADABLE_SAMPLE_PRODUCT_ID');
			$table->string('sample_url')->nullable();
			$table->string('sample_file')->nullable();
			$table->string('sample_type', 20)->nullable();
			$table->integer('sort_order')->unsigned()->default(0);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('downloadable_sample');
	}

}
