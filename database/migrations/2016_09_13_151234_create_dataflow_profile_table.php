<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateDataflowProfileTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('dataflow_profile', function(Blueprint $table)
		{
			$table->increments('profile_id');
			$table->string('name')->nullable();
			$table->timestamps();
			$table->text('actions_xml', 65535)->nullable();
			$table->text('gui_data', 65535)->nullable();
			$table->string('direction', 6)->nullable();
			$table->string('entity_type', 64)->nullable();
			$table->smallInteger('store_id')->unsigned()->default(0);
			$table->string('data_transfer', 11)->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('dataflow_profile');
	}

}
