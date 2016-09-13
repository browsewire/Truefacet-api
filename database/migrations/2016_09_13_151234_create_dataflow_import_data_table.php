<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateDataflowImportDataTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('dataflow_import_data', function(Blueprint $table)
		{
			$table->integer('import_id', true);
			$table->integer('session_id')->nullable()->index('IDX_DATAFLOW_IMPORT_DATA_SESSION_ID');
			$table->integer('serial_number')->default(0);
			$table->text('value', 65535)->nullable();
			$table->integer('status')->default(0);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('dataflow_import_data');
	}

}
