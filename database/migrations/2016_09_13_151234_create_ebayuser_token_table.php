<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateEbayuserTokenTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('ebayuser_token', function(Blueprint $table)
		{
			$table->integer('id', true);
			$table->string('user_emailid', 50)->nullable();
			$table->string('user_id', 50)->nullable();
			$table->string('user_token', 1000);
			$table->dateTime('token_registration')->default('0000-00-00 00:00:00');
			$table->integer('status')->nullable();
			$table->string('running_status', 100)->nullable();
			$table->dateTime('running_starttime')->nullable();
			$table->dateTime('running_endtime')->nullable();
			$table->string('importtype', 100)->nullable();
			$table->integer('error_count')->nullable()->default(0);
			$table->integer('tf_user_id')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('ebayuser_token');
	}

}
