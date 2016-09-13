<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproOrderChangeTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_order_change', function(Blueprint $table)
		{
			$table->increments('id');
			$table->string('component', 10);
			$table->integer('order_id')->unsigned()->index('order_id');
			$table->string('action', 50)->index('action');
			$table->text('params');
			$table->boolean('creator_type')->default(0)->index('creator_type');
			$table->boolean('processing_attempt_count')->default(0)->index('processing_attempt_count');
			$table->dateTime('processing_attempt_date')->nullable();
			$table->string('hash', 50)->nullable()->index('hash');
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
		Schema::drop('m2epro_order_change');
	}

}
