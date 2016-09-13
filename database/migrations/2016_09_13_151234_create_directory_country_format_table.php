<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateDirectoryCountryFormatTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('directory_country_format', function(Blueprint $table)
		{
			$table->increments('country_format_id');
			$table->string('country_id', 2);
			$table->string('type', 30);
			$table->text('format', 65535);
			$table->unique(['country_id','type'], 'UNQ_DIRECTORY_COUNTRY_FORMAT_COUNTRY_ID_TYPE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('directory_country_format');
	}

}
