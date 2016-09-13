<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproOrderLogTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_order_log', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('order_id')->unsigned()->nullable()->index('order_id');
			$table->boolean('type')->default(2)->index('type');
			$table->boolean('initiator')->default(0)->index('initiator');
			$table->text('message', 65535);
			$table->string('component_mode', 10)->nullable()->index('component_mode');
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
		Schema::drop('m2epro_order_log');
	}

}
