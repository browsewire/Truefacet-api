<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateReportEventTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('report_event', function(Blueprint $table)
		{
			$table->bigInteger('event_id', true)->unsigned();
			$table->timestamp('logged_at')->default(DB::raw('CURRENT_TIMESTAMP'));
			$table->smallInteger('event_type_id')->unsigned()->default(0)->index('IDX_REPORT_EVENT_EVENT_TYPE_ID');
			$table->integer('object_id')->unsigned()->default(0)->index('IDX_REPORT_EVENT_OBJECT_ID');
			$table->integer('subject_id')->unsigned()->default(0)->index('IDX_REPORT_EVENT_SUBJECT_ID');
			$table->smallInteger('subtype')->unsigned()->default(0)->index('IDX_REPORT_EVENT_SUBTYPE');
			$table->smallInteger('store_id')->unsigned()->index('IDX_REPORT_EVENT_STORE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('report_event');
	}

}
