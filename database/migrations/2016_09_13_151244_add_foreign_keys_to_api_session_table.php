<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToApiSessionTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('api_session', function(Blueprint $table)
		{
			$table->foreign('user_id', 'FK_API_SESSION_USER_ID_API_USER_USER_ID')->references('user_id')->on('api_user')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('api_session', function(Blueprint $table)
		{
			$table->dropForeign('FK_API_SESSION_USER_ID_API_USER_USER_ID');
		});
	}

}
