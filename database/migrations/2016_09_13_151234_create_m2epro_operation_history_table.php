<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproOperationHistoryTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_operation_history', function(Blueprint $table)
		{
			$table->increments('id');
			$table->string('nick')->index('nick');
			$table->integer('parent_id')->unsigned()->nullable()->index('parent_id');
			$table->boolean('initiator')->default(0)->index('initiator');
			$table->dateTime('start_date')->index('start_date');
			$table->dateTime('end_date')->nullable()->index('end_date');
			$table->text('data', 65535)->nullable();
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
		Schema::drop('m2epro_operation_history');
	}

}
