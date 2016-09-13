<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToDirectoryCountryRegionNameTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('directory_country_region_name', function(Blueprint $table)
		{
			$table->foreign('region_id', 'FK_D7CFDEB379F775328EB6F62695E2B3E1')->references('region_id')->on('directory_country_region')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('directory_country_region_name', function(Blueprint $table)
		{
			$table->dropForeign('FK_D7CFDEB379F775328EB6F62695E2B3E1');
		});
	}

}
