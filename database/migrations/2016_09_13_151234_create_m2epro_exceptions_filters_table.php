<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproExceptionsFiltersTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_exceptions_filters', function(Blueprint $table)
		{
			$table->increments('id');
			$table->string('title');
			$table->text('preg_match', 65535);
			$table->boolean('type');
			$table->dateTime('create_date')->nullable();
			$table->dateTime('update_date')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_exceptions_filters');
	}

}
