<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToDataflowBatchTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('dataflow_batch', function(Blueprint $table)
		{
			$table->foreign('profile_id', 'FK_DATAFLOW_BATCH_PROFILE_ID_DATAFLOW_PROFILE_PROFILE_ID')->references('profile_id')->on('dataflow_profile')->onUpdate('NO ACTION')->onDelete('CASCADE');
			$table->foreign('store_id', 'FK_DATAFLOW_BATCH_STORE_ID_CORE_STORE_STORE_ID')->references('store_id')->on('core_store')->onUpdate('NO ACTION')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('dataflow_batch', function(Blueprint $table)
		{
			$table->dropForeign('FK_DATAFLOW_BATCH_PROFILE_ID_DATAFLOW_PROFILE_PROFILE_ID');
			$table->dropForeign('FK_DATAFLOW_BATCH_STORE_ID_CORE_STORE_STORE_ID');
		});
	}

}
