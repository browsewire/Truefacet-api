<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateDirectoryCountryRegionNameTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('directory_country_region_name', function(Blueprint $table)
		{
			$table->string('locale', 8);
			$table->integer('region_id')->unsigned()->default(0)->index('IDX_DIRECTORY_COUNTRY_REGION_NAME_REGION_ID');
			$table->string('name');
			$table->primary(['locale','region_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('directory_country_region_name');
	}

}
