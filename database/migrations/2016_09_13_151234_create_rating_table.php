<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateRatingTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('rating', function(Blueprint $table)
		{
			$table->smallInteger('rating_id', true)->unsigned();
			$table->smallInteger('entity_id')->unsigned()->default(0)->index('IDX_RATING_ENTITY_ID');
			$table->string('rating_code', 64)->unique('UNQ_RATING_RATING_CODE');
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
		Schema::drop('rating');
	}

}
