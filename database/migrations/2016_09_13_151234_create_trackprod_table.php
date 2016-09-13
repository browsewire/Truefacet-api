<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateTrackprodTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('trackprod', function(Blueprint $table)
		{
			$table->increments('trackprod_id');
			$table->integer('vendor_id')->unsigned()->nullable();
			$table->string('vendor_email')->nullable();
			$table->dateTime('date')->nullable();
			$table->integer('num_disable')->unsigned()->nullable();
			$table->integer('num_enable')->unsigned()->nullable();
			$table->integer('num_in_stock')->unsigned()->nullable();
			$table->integer('num_out_of_stock')->unsigned()->nullable();
			$table->integer('qty')->unsigned()->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('trackprod');
	}

}
