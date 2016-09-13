<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateRanviFeedEntityTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('ranvi_feed_entity', function(Blueprint $table)
		{
			$table->smallInteger('id', true);
			$table->string('name');
			$table->smallInteger('store_id');
			$table->string('type', 32);
			$table->smallInteger('status');
			$table->string('filename');
			$table->text('content', 65535);
			$table->text('filter', 65535)->nullable();
			$table->dateTime('generated_at')->default('0000-00-00 00:00:00');
			$table->dateTime('cron_started_at')->default('0000-00-00 00:00:00');
			$table->boolean('show_headers')->nullable();
			$table->string('enclosure', 32)->nullable();
			$table->string('delimiter', 32)->nullable();
			$table->boolean('remove_lb')->nullable()->default(0);
			$table->integer('iteration_limit')->nullable()->default(0);
			$table->string('upload_day', 32)->nullable();
			$table->smallInteger('upload_hour')->nullable();
			$table->smallInteger('upload_hour_to')->nullable();
			$table->smallInteger('upload_interval')->nullable();
			$table->boolean('use_layer')->default(1);
			$table->boolean('use_disabled')->default(1);
			$table->smallInteger('restart_cron')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('ranvi_feed_entity');
	}

}
