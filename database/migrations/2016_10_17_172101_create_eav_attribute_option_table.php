<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateEavAttributeOptionTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('eav_attribute_option', function(Blueprint $table)
		{
			$table->increments('option_id');
			$table->smallInteger('attribute_id')->unsigned()->default(0)->index('IDX_EAV_ATTRIBUTE_OPTION_ATTRIBUTE_ID');
			$table->smallInteger('sort_order')->unsigned()->default(0);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('eav_attribute_option');
	}

}
