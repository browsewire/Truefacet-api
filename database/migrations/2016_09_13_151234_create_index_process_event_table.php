<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateIndexProcessEventTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('index_process_event', function(Blueprint $table)
		{
			$table->integer('process_id')->unsigned();
			$table->bigInteger('event_id')->unsigned()->index('IDX_INDEX_PROCESS_EVENT_EVENT_ID');
			$table->string('status', 7)->default('new');
			$table->primary(['process_id','event_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('index_process_event');
	}

}
