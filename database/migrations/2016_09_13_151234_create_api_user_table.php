<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateApiUserTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('api_user', function(Blueprint $table)
		{
			$table->increments('user_id');
			$table->string('firstname', 32)->nullable();
			$table->string('lastname', 32)->nullable();
			$table->string('email', 128)->nullable();
			$table->string('username', 40)->nullable();
			$table->string('api_key', 100)->nullable();
			$table->timestamp('created')->default(DB::raw('CURRENT_TIMESTAMP'));
			$table->dateTime('modified')->nullable();
			$table->smallInteger('lognum')->unsigned()->default(0);
			$table->smallInteger('reload_acl_flag')->default(0);
			$table->smallInteger('is_active')->default(1);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('api_user');
	}

}
