<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToBrontoReminderRuleTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('bronto_reminder_rule', function(Blueprint $table)
		{
			$table->foreign('salesrule_id', 'FK_BRONTO_REMINDER_SALESRULE')->references('rule_id')->on('salesrule')->onUpdate('CASCADE')->onDelete('SET NULL');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('bronto_reminder_rule', function(Blueprint $table)
		{
			$table->dropForeign('FK_BRONTO_REMINDER_SALESRULE');
		});
	}

}
