<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproProcessingRequestTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_processing_request', function(Blueprint $table)
		{
			$table->increments('id');
			$table->string('component', 10)->index('component');
			$table->boolean('perform_type')->default(1)->index('perform_type');
			$table->integer('next_part')->unsigned()->nullable()->index('next_part');
			$table->string('hash')->index('hash');
			$table->string('processing_hash')->index('processing_hash');
			$table->text('request_body');
			$table->string('responser_model')->index('responser_model');
			$table->text('responser_params');
			$table->dateTime('expiration_date');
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
		Schema::drop('m2epro_processing_request');
	}

}
