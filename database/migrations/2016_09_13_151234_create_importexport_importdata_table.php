<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateImportexportImportdataTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('importexport_importdata', function(Blueprint $table)
		{
			$table->increments('id');
			$table->string('entity', 50);
			$table->string('behavior', 10)->default('append');
			$table->text('data')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('importexport_importdata');
	}

}
