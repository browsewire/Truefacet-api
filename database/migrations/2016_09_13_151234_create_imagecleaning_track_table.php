<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateImagecleaningTrackTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('imagecleaning_track', function(Blueprint $table)
		{
			$table->integer('id', true);
			$table->string('entity_id');
			$table->string('image_name');
			$table->string('status');
			$table->index(['entity_id','image_name','status'], 'entity_id');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('imagecleaning_track');
	}

}
