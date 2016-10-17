<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCoreConfigDataTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('core_config_data', function(Blueprint $table)
		{
			$table->increments('config_id');
			$table->string('scope', 8)->default('default');
			$table->integer('scope_id')->default(0);
			$table->string('path')->default('general');
			$table->text('value', 65535)->nullable();
			$table->unique(['scope','scope_id','path'], 'UNQ_CORE_CONFIG_DATA_SCOPE_SCOPE_ID_PATH');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('core_config_data');
	}

}
