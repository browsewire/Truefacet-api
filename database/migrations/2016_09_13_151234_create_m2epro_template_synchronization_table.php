<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproTemplateSynchronizationTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_template_synchronization', function(Blueprint $table)
		{
			$table->increments('id');
			$table->string('title')->index('title');
			$table->boolean('revise_change_listing')->index('revise_change_listing');
			$table->boolean('revise_change_selling_format_template')->index('revise_change_selling_format_template');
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
		Schema::drop('m2epro_template_synchronization');
	}

}
