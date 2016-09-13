<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCaptchaLogTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('captcha_log', function(Blueprint $table)
		{
			$table->string('type', 32);
			$table->string('value', 32);
			$table->integer('count')->unsigned()->default(0);
			$table->dateTime('updated_at')->nullable();
			$table->primary(['type','value']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('captcha_log');
	}

}
