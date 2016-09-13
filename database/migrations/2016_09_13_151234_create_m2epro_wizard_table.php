<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproWizardTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_wizard', function(Blueprint $table)
		{
			$table->increments('id');
			$table->string('nick')->index('nick');
			$table->string('view');
			$table->integer('status')->unsigned();
			$table->string('step')->nullable();
			$table->boolean('type');
			$table->integer('priority')->unsigned();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_wizard');
	}

}
