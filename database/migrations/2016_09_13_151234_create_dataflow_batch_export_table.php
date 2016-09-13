<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateDataflowBatchExportTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('dataflow_batch_export', function(Blueprint $table)
		{
			$table->bigInteger('batch_export_id', true)->unsigned();
			$table->integer('batch_id')->unsigned()->default(0)->index('IDX_DATAFLOW_BATCH_EXPORT_BATCH_ID');
			$table->text('batch_data')->nullable();
			$table->smallInteger('status')->unsigned()->default(0);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('dataflow_batch_export');
	}

}
