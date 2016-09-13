<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateXmlconnectQueueTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('xmlconnect_queue', function(Blueprint $table)
		{
			$table->increments('queue_id');
			$table->dateTime('create_time')->nullable();
			$table->dateTime('exec_time')->nullable();
			$table->integer('template_id')->unsigned()->index('FK_2019AEC5FC55A516965583447CA26B14');
			$table->string('push_title', 140);
			$table->string('message_title')->nullable()->default('');
			$table->text('content', 65535)->nullable();
			$table->smallInteger('status')->unsigned()->default(0);
			$table->string('type', 12);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('xmlconnect_queue');
	}

}
