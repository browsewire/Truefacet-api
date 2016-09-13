<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateApiSessionTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('api_session', function(Blueprint $table)
		{
			$table->integer('user_id')->unsigned()->default(0)->index('IDX_API_SESSION_USER_ID');
			$table->timestamp('logdate')->default(DB::raw('CURRENT_TIMESTAMP'));
			$table->string('sessid', 40)->nullable()->index('IDX_API_SESSION_SESSID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('api_session');
	}

}
