<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateDownloadableLinkPriceTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('downloadable_link_price', function(Blueprint $table)
		{
			$table->increments('price_id');
			$table->integer('link_id')->unsigned()->default(0)->index('IDX_DOWNLOADABLE_LINK_PRICE_LINK_ID');
			$table->smallInteger('website_id')->unsigned()->default(0)->index('IDX_DOWNLOADABLE_LINK_PRICE_WEBSITE_ID');
			$table->decimal('price', 12, 4)->default(0.0000);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('downloadable_link_price');
	}

}
