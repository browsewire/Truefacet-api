<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateLogSummaryTypeTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('log_summary_type', function(Blueprint $table)
		{
			$table->smallInteger('type_id', true)->unsigned();
			$table->string('type_code', 64);
			$table->smallInteger('period')->unsigned()->default(0);
			$table->string('period_type', 6)->default('MINUTE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('log_summary_type');
	}

}
