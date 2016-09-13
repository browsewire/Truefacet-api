<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproStopQueueTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_stop_queue', function(Blueprint $table)
		{
			$table->increments('id');
			$table->text('item_data', 65535);
			$table->string('account_hash')->index('account_hash');
			$table->integer('marketplace_id')->unsigned()->nullable()->index('marketplace_id');
			$table->string('component_mode')->index('component_mode');
			$table->boolean('is_processed')->default(0)->index('is_processed');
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
		Schema::drop('m2epro_stop_queue');
	}

}
