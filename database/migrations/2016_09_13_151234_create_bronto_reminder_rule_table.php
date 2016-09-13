<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateBrontoReminderRuleTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('bronto_reminder_rule', function(Blueprint $table)
		{
			$table->increments('rule_id');
			$table->string('name')->default('');
			$table->text('description', 65535);
			$table->text('conditions_serialized', 16777215);
			$table->text('condition_sql', 16777215)->nullable();
			$table->boolean('is_active')->default(0);
			$table->integer('salesrule_id')->unsigned()->nullable()->index('IDX_BRONTO_REMINDER_SALESRULE');
			$table->integer('product_recommendation_id')->unsigned()->nullable();
			$table->string('schedule')->default('');
			$table->string('default_label')->default('');
			$table->text('default_description', 65535);
			$table->dateTime('active_from')->nullable();
			$table->dateTime('active_to')->nullable();
			$table->enum('send_to', array('user','guest','both'))->nullable()->default('both');
			$table->integer('send_limit')->nullable()->default(1);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('bronto_reminder_rule');
	}

}
