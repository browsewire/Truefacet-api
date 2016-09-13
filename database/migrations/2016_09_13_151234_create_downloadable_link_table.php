<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateDownloadableLinkTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('downloadable_link', function(Blueprint $table)
		{
			$table->increments('link_id');
			$table->integer('product_id')->unsigned()->default(0)->index('IDX_DOWNLOADABLE_LINK_PRODUCT_ID');
			$table->integer('sort_order')->unsigned()->default(0);
			$table->integer('number_of_downloads')->nullable();
			$table->smallInteger('is_shareable')->unsigned()->default(0);
			$table->string('link_url')->nullable();
			$table->string('link_file')->nullable();
			$table->string('link_type', 20)->nullable();
			$table->string('sample_url')->nullable();
			$table->string('sample_file')->nullable();
			$table->string('sample_type', 20)->nullable();
			$table->index(['product_id','sort_order'], 'IDX_DOWNLOADABLE_LINK_PRODUCT_ID_SORT_ORDER');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('downloadable_link');
	}

}
