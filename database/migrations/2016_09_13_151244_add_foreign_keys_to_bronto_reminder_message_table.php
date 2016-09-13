<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToBrontoReminderMessageTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('bronto_reminder_message', function(Blueprint $table)
		{
			$table->foreign('rule_id', 'FK_BRONTO_REMINDER_MESSAGE_RULE')->references('rule_id')->on('bronto_reminder_rule')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('bronto_reminder_message', function(Blueprint $table)
		{
			$table->dropForeign('FK_BRONTO_REMINDER_MESSAGE_RULE');
		});
	}

}
