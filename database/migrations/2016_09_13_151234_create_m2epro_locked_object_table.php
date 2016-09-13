<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproLockedObjectTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_locked_object', function(Blueprint $table)
		{
			$table->increments('id');
			$table->string('model_name')->index('model_name');
			$table->integer('object_id')->unsigned()->index('object_id');
			$table->string('related_hash')->nullable()->index('related_hash');
			$table->string('tag')->nullable()->index('tag');
			$table->string('description')->nullable();
			$table->dateTime('update_date')->nullable();
			$table->dateTime('create_date')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_locked_object');
	}

}
