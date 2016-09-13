<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateRatingEntityTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('rating_entity', function(Blueprint $table)
		{
			$table->smallInteger('entity_id', true)->unsigned();
			$table->string('entity_code', 64)->unique('UNQ_RATING_ENTITY_ENTITY_CODE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('rating_entity');
	}

}
