<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateOauthTokenTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('oauth_token', function(Blueprint $table)
		{
			$table->increments('entity_id');
			$table->integer('consumer_id')->unsigned()->index('IDX_OAUTH_TOKEN_CONSUMER_ID');
			$table->integer('admin_id')->unsigned()->nullable()->index('FK_OAUTH_TOKEN_ADMIN_ID_ADMIN_USER_USER_ID');
			$table->integer('customer_id')->unsigned()->nullable()->index('FK_OAUTH_TOKEN_CUSTOMER_ID_CUSTOMER_ENTITY_ENTITY_ID');
			$table->string('type', 16);
			$table->string('token', 32)->unique('UNQ_OAUTH_TOKEN_TOKEN');
			$table->string('secret', 32);
			$table->string('verifier', 32)->nullable();
			$table->string('callback_url');
			$table->smallInteger('revoked')->unsigned()->default(0);
			$table->smallInteger('authorized')->unsigned()->default(0);
			$table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('oauth_token');
	}

}
