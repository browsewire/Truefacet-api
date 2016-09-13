<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateOpAvataxQueueTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('op_avatax_queue', function(Blueprint $table)
		{
			$table->increments('id');
			$table->smallInteger('store_id')->unsigned()->nullable();
			$table->integer('entity_id')->unsigned();
			$table->string('entity_increment_id', 50);
			$table->enum('type', array('Invoice','Credit memo'));
			$table->enum('status', array('Pending','Retry pending','Failed','Complete','Unbalanced'))->default('Pending');
			$table->boolean('attempt')->default(0);
			$table->string('message')->nullable();
			$table->timestamps();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('op_avatax_queue');
	}

}
