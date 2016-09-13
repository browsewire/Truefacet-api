<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateXmlconnectNotificationTemplateTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('xmlconnect_notification_template', function(Blueprint $table)
		{
			$table->increments('template_id');
			$table->string('name');
			$table->string('push_title', 140);
			$table->string('message_title');
			$table->text('content', 65535);
			$table->dateTime('created_at')->nullable();
			$table->dateTime('modified_at')->nullable();
			$table->smallInteger('application_id')->unsigned()->index('FK_F9927C7518A907CF5C350942FD296DC3');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('xmlconnect_notification_template');
	}

}
