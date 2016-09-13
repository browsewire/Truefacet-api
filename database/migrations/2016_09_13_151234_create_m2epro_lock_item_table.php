<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproLockItemTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_lock_item', function(Blueprint $table)
		{
			$table->increments('id');
			$table->string('nick')->index('nick');
			$table->integer('parent_id')->unsigned()->nullable()->index('parent_id');
			$table->boolean('kill_now')->default(0);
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
		Schema::drop('m2epro_lock_item');
	}

}
