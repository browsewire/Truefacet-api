<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproMarketplaceTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_marketplace', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('native_id')->unsigned();
			$table->string('title');
			$table->string('code');
			$table->string('url');
			$table->boolean('status')->default(0);
			$table->integer('sorder')->unsigned()->default(0);
			$table->string('group_title');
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
		Schema::drop('m2epro_marketplace');
	}

}
