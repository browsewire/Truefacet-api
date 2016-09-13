<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToBrontoReminderRuleCouponTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('bronto_reminder_rule_coupon', function(Blueprint $table)
		{
			$table->foreign('rule_id', 'FK_BRONTO_REMINDER_RULE_COUPON')->references('rule_id')->on('bronto_reminder_rule')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('bronto_reminder_rule_coupon', function(Blueprint $table)
		{
			$table->dropForeign('FK_BRONTO_REMINDER_RULE_COUPON');
		});
	}

}
