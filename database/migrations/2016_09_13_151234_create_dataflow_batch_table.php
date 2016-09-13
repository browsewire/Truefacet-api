<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateDataflowBatchTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('dataflow_batch', function(Blueprint $table)
		{
			$table->increments('batch_id');
			$table->integer('profile_id')->unsigned()->default(0)->index('IDX_DATAFLOW_BATCH_PROFILE_ID');
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_DATAFLOW_BATCH_STORE_ID');
			$table->string('adapter', 128)->nullable();
			$table->text('params', 65535)->nullable();
			$table->dateTime('created_at')->nullable()->index('IDX_DATAFLOW_BATCH_CREATED_AT');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('dataflow_batch');
	}

}
