<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateLogSummaryTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('log_summary', function(Blueprint $table)
		{
			$table->bigInteger('summary_id', true)->unsigned();
			$table->smallInteger('store_id')->unsigned();
			$table->smallInteger('type_id')->unsigned()->nullable();
			$table->integer('visitor_count')->default(0);
			$table->integer('customer_count')->default(0);
			$table->timestamp('add_date')->default(DB::raw('CURRENT_TIMESTAMP'));
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('log_summary');
	}

}
