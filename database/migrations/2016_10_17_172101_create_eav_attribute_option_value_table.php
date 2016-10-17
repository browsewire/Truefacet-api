<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateEavAttributeOptionValueTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('eav_attribute_option_value', function(Blueprint $table)
		{
			$table->increments('value_id');
			$table->integer('option_id')->unsigned()->default(0)->index('IDX_EAV_ATTRIBUTE_OPTION_VALUE_OPTION_ID');
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_EAV_ATTRIBUTE_OPTION_VALUE_STORE_ID');
			$table->string('value');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('eav_attribute_option_value');
	}

}
