<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateReportEventTypesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('report_event_types', function(Blueprint $table)
		{
			$table->smallInteger('event_type_id', true)->unsigned();
			$table->string('event_name', 64);
			$table->smallInteger('customer_login')->unsigned()->default(0);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('report_event_types');
	}

}
