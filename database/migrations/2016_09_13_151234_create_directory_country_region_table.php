<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateDirectoryCountryRegionTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('directory_country_region', function(Blueprint $table)
		{
			$table->increments('region_id');
			$table->string('country_id', 4)->default('0')->index('IDX_DIRECTORY_COUNTRY_REGION_COUNTRY_ID');
			$table->string('code', 32);
			$table->string('default_name')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('directory_country_region');
	}

}
