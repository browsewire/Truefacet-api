<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCoreVariableValueTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('core_variable_value', function(Blueprint $table)
		{
			$table->foreign('store_id', 'FK_CORE_VARIABLE_VALUE_STORE_ID_CORE_STORE_STORE_ID')->references('store_id')->on('core_store')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('variable_id', 'FK_CORE_VARIABLE_VALUE_VARIABLE_ID_CORE_VARIABLE_VARIABLE_ID')->references('variable_id')->on('core_variable')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('core_variable_value', function(Blueprint $table)
		{
			$table->dropForeign('FK_CORE_VARIABLE_VALUE_STORE_ID_CORE_STORE_STORE_ID');
			$table->dropForeign('FK_CORE_VARIABLE_VALUE_VARIABLE_ID_CORE_VARIABLE_VARIABLE_ID');
		});
	}

}
