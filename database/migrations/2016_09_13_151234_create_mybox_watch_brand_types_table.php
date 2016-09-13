<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateMyboxWatchBrandTypesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('mybox_watch_brand_types', function(Blueprint $table)
		{
			$table->integer('id', true);
			$table->string('brand');
			$table->string('brand_type');
			$table->integer('type_percent')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('mybox_watch_brand_types');
	}

}
