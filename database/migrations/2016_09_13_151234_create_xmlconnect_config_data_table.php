<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateXmlconnectConfigDataTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('xmlconnect_config_data', function(Blueprint $table)
		{
			$table->smallInteger('application_id')->unsigned();
			$table->string('category', 60)->default('default');
			$table->string('path', 250);
			$table->text('value', 65535);
			$table->unique(['application_id','category','path'], 'UNQ_XMLCONNECT_CONFIG_DATA_APPLICATION_ID_CATEGORY_PATH');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('xmlconnect_config_data');
	}

}
