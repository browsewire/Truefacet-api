<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSitemapTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sitemap', function(Blueprint $table)
		{
			$table->increments('sitemap_id');
			$table->string('sitemap_type', 32)->nullable();
			$table->string('sitemap_filename', 32)->nullable();
			$table->string('sitemap_path')->nullable();
			$table->dateTime('sitemap_time')->nullable();
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_SITEMAP_STORE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sitemap');
	}

}
