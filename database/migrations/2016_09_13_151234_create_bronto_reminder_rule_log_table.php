<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateBrontoReminderRuleLogTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('bronto_reminder_rule_log', function(Blueprint $table)
		{
			$table->increments('log_id');
			$table->integer('rule_id')->unsigned()->index('IDX_BRONTO_REMINDER_LOG_RULE');
			$table->string('unique_id');
			$table->dateTime('sent_at');
			$table->string('bronto_delivery_id')->nullable();
			$table->string('bronto_message_id')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('bronto_reminder_rule_log');
	}

}
