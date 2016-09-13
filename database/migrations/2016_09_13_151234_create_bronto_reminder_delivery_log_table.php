<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateBrontoReminderDeliveryLogTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('bronto_reminder_delivery_log', function(Blueprint $table)
		{
			$table->increments('log_id');
			$table->integer('customer_id')->unsigned()->nullable();
			$table->string('customer_email')->nullable()->index('IDX_BRONTO_REMINDER_LOG_CUSTOMER_EMAIL');
			$table->string('contact_id', 36)->nullable();
			$table->string('message_id', 36);
			$table->string('message_name', 64)->nullable();
			$table->string('delivery_id', 36)->nullable();
			$table->dateTime('sent_at')->nullable()->index('IDX_BRONTO_REMINDER_LOG_SENT_AT');
			$table->smallInteger('success')->unsigned()->default(0);
			$table->string('error')->nullable();
			$table->text('fields', 65535)->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('bronto_reminder_delivery_log');
	}

}
