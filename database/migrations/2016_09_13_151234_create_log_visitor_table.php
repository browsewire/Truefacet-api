<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateLogVisitorTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('log_visitor', function(Blueprint $table)
		{
			$table->bigInteger('visitor_id', true)->unsigned();
			$table->string('session_id', 64);
			$table->dateTime('first_visit_at')->nullable();
			$table->dateTime('last_visit_at')->default('0000-00-00 00:00:00');
			$table->bigInteger('last_url_id')->unsigned()->default(0);
			$table->smallInteger('store_id')->unsigned();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('log_visitor');
	}

}
