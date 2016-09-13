<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateRatingOptionTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('rating_option', function(Blueprint $table)
		{
			$table->increments('option_id');
			$table->smallInteger('rating_id')->unsigned()->default(0)->index('IDX_RATING_OPTION_RATING_ID');
			$table->string('code', 32);
			$table->smallInteger('value')->unsigned()->default(0);
			$table->smallInteger('position')->unsigned()->default(0);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('rating_option');
	}

}
