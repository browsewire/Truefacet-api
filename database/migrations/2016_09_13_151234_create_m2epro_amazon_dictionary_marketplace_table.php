<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproAmazonDictionaryMarketplaceTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_amazon_dictionary_marketplace', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('marketplace_id')->unsigned()->index('marketplace_id');
			$table->text('nodes');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_amazon_dictionary_marketplace');
	}

}
