<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSmtpproEmailLogTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('smtppro_email_log', function(Blueprint $table)
		{
			$table->increments('email_id');
			$table->timestamp('log_at')->default(DB::raw('CURRENT_TIMESTAMP'))->index('log_at');
			$table->string('to')->default('');
			$table->string('template')->nullable();
			$table->string('subject')->nullable();
			$table->text('email_body', 65535)->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('smtppro_email_log');
	}

}
