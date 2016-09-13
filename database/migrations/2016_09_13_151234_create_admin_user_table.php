<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateAdminUserTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('admin_user', function(Blueprint $table)
		{
			$table->increments('user_id');
			$table->string('firstname', 32)->nullable();
			$table->string('lastname', 32)->nullable();
			$table->string('email', 128)->nullable();
			$table->string('username', 40)->nullable()->unique('UNQ_ADMIN_USER_USERNAME');
			$table->string('password', 100)->nullable();
			$table->timestamp('created')->default(DB::raw('CURRENT_TIMESTAMP'));
			$table->dateTime('modified')->nullable();
			$table->dateTime('logdate')->nullable();
			$table->smallInteger('lognum')->unsigned()->default(0);
			$table->smallInteger('reload_acl_flag')->default(0);
			$table->smallInteger('is_active')->default(1);
			$table->text('extra', 65535)->nullable();
			$table->text('rp_token', 65535)->nullable();
			$table->dateTime('rp_token_created_at')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('admin_user');
	}

}
