<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCybermondayImageTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('cybermonday_image', function(Blueprint $table)
		{
			$table->integer('id', true);
			$table->string('img');
			$table->integer('pair_id')->unsigned();
			$table->integer('is_correct');
			$table->integer('is_active');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('cybermonday_image');
	}

}
