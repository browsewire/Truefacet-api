<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproAttributeSetTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_attribute_set', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('object_id')->unsigned()->index('object_id');
			$table->boolean('object_type')->index('object_type');
			$table->integer('attribute_set_id')->unsigned()->index('attribute_set_id');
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
		Schema::drop('m2epro_attribute_set');
	}

}
