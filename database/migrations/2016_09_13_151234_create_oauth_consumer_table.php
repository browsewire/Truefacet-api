<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateOauthConsumerTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('oauth_consumer', function(Blueprint $table)
		{
			$table->increments('entity_id');
			$table->timestamps();
			$table->string('name');
			$table->string('key', 32)->unique('UNQ_OAUTH_CONSUMER_KEY');
			$table->string('secret', 32)->unique('UNQ_OAUTH_CONSUMER_SECRET');
			$table->string('callback_url')->nullable();
			$table->string('rejected_callback_url');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('oauth_consumer');
	}

}
