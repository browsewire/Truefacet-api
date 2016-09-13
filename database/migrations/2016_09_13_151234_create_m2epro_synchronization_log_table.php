<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproSynchronizationLogTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_synchronization_log', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('operation_history_id')->unsigned()->nullable()->index('operation_history_id');
			$table->boolean('task')->default(0)->index('task');
			$table->boolean('initiator')->default(0)->index('initiator');
			$table->string('creator')->nullable()->index('creator');
			$table->boolean('type')->default(1)->index('type');
			$table->boolean('priority')->default(3)->index('priority');
			$table->text('description', 65535)->nullable();
			$table->string('component_mode', 10)->nullable()->index('component_mode');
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
		Schema::drop('m2epro_synchronization_log');
	}

}
