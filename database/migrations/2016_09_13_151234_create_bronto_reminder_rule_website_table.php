<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateBrontoReminderRuleWebsiteTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('bronto_reminder_rule_website', function(Blueprint $table)
		{
			$table->integer('rule_id')->unsigned();
			$table->smallInteger('website_id')->unsigned()->index('IDX_BRONTO_REMINDER_WEBSITE');
			$table->primary(['rule_id','website_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('bronto_reminder_rule_website');
	}

}
