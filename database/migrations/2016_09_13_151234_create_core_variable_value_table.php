<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCoreVariableValueTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('core_variable_value', function(Blueprint $table)
		{
			$table->increments('value_id');
			$table->integer('variable_id')->unsigned()->default(0)->index('IDX_CORE_VARIABLE_VALUE_VARIABLE_ID');
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_CORE_VARIABLE_VALUE_STORE_ID');
			$table->text('plain_value', 65535)->nullable();
			$table->text('html_value', 65535)->nullable();
			$table->unique(['variable_id','store_id'], 'UNQ_CORE_VARIABLE_VALUE_VARIABLE_ID_STORE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('core_variable_value');
	}

}
