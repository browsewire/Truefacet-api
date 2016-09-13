<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateBrontoReminderMessageTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('bronto_reminder_message', function(Blueprint $table)
		{
			$table->integer('rule_id')->unsigned()->index('IDX_BRONTO_REMINDER_MESSAGE_RULE');
			$table->smallInteger('store_id');
			$table->string('message_id')->default('')->index('IDX_BRONTO_REMINDER_MESSAGE');
			$table->string('send_type', 20)->default('transactional');
			$table->integer('send_flags')->unsigned()->nullable();
			$table->string('label')->nullable();
			$table->text('description', 65535)->nullable();
			$table->primary(['rule_id','store_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('bronto_reminder_message');
	}

}
