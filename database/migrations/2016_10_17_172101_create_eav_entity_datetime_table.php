<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateEavEntityDatetimeTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('eav_entity_datetime', function(Blueprint $table)
		{
			$table->integer('value_id', true);
			$table->smallInteger('entity_type_id')->unsigned()->index('IDX_EAV_ENTITY_DATETIME_ENTITY_TYPE_ID');
			$table->smallInteger('attribute_id')->unsigned()->index('IDX_EAV_ENTITY_DATETIME_ATTRIBUTE_ID');
			$table->smallInteger('store_id')->unsigned()->index('IDX_EAV_ENTITY_DATETIME_STORE_ID');
			$table->integer('entity_id')->unsigned()->index('IDX_EAV_ENTITY_DATETIME_ENTITY_ID');
			$table->dateTime('value')->default('0000-00-00 00:00:00');
			$table->unique(['entity_id','attribute_id','store_id'], 'UNQ_EAV_ENTITY_DATETIME_ENTITY_ID_ATTRIBUTE_ID_STORE_ID');
			$table->index(['attribute_id','value'], 'IDX_EAV_ENTITY_DATETIME_ATTRIBUTE_ID_VALUE');
			$table->index(['entity_type_id','value'], 'IDX_EAV_ENTITY_DATETIME_ENTITY_TYPE_ID_VALUE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('eav_entity_datetime');
	}

}
