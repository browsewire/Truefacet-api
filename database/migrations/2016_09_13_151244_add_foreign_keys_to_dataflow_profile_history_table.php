<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToDataflowProfileHistoryTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('dataflow_profile_history', function(Blueprint $table)
		{
			$table->foreign('profile_id', 'FK_AEA06B0C500063D3CE6EA671AE776645')->references('profile_id')->on('dataflow_profile')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('dataflow_profile_history', function(Blueprint $table)
		{
			$table->dropForeign('FK_AEA06B0C500063D3CE6EA671AE776645');
		});
	}

}
