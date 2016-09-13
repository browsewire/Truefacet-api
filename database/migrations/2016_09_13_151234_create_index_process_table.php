<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateIndexProcessTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('index_process', function(Blueprint $table)
		{
			$table->increments('process_id');
			$table->string('indexer_code', 32)->unique('UNQ_INDEX_PROCESS_INDEXER_CODE');
			$table->string('status', 15)->default('pending');
			$table->dateTime('started_at')->nullable();
			$table->dateTime('ended_at')->nullable();
			$table->string('mode', 9)->default('real_time');
			$table->timestamp('updated_at')->nullable()->default(DB::raw('CURRENT_TIMESTAMP'));
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('index_process');
	}

}
