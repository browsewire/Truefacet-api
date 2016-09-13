<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateDataflowBatchImportTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('dataflow_batch_import', function(Blueprint $table)
		{
			$table->bigInteger('batch_import_id', true)->unsigned();
			$table->integer('batch_id')->unsigned()->default(0)->index('IDX_DATAFLOW_BATCH_IMPORT_BATCH_ID');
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
		Schema::drop('dataflow_batch_import');
	}

}
