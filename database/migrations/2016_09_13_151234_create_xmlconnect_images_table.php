<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateXmlconnectImagesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('xmlconnect_images', function(Blueprint $table)
		{
			$table->increments('image_id');
			$table->smallInteger('application_id')->unsigned()->index('FK_6C55A623A089E4FEA9201FFE01693167');
			$table->string('image_file');
			$table->string('image_type');
			$table->integer('order')->unsigned();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('xmlconnect_images');
	}

}
