<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCronScheduleTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('cron_schedule', function(Blueprint $table)
		{
			$table->increments('schedule_id');
			$table->string('job_code')->default('0')->index('IDX_CRON_SCHEDULE_JOB_CODE');
			$table->string('status', 7)->default('pending');
			$table->text('messages', 65535)->nullable();
			$table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
			$table->dateTime('scheduled_at')->nullable();
			$table->dateTime('executed_at')->nullable();
			$table->dateTime('finished_at')->nullable();
			$table->index(['scheduled_at','status'], 'IDX_CRON_SCHEDULE_SCHEDULED_AT_STATUS');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('cron_schedule');
	}

}
