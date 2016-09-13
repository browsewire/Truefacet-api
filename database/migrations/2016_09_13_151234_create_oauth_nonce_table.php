<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateOauthNonceTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('oauth_nonce', function(Blueprint $table)
		{
			$table->string('nonce', 32)->unique('UNQ_OAUTH_NONCE_NONCE');
			$table->integer('timestamp')->unsigned();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('oauth_nonce');
	}

}
