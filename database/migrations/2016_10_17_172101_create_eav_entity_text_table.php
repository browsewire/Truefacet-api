<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateEavEntityTextTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('eav_entity_text', function(Blueprint $table)
		{
			$table->integer('value_id', true);
			$table->smallInteger('entity_type_id')->unsigned()->index('IDX_EAV_ENTITY_TEXT_ENTITY_TYPE_ID');
			$table->smallInteger('attribute_id')->unsigned()->index('IDX_EAV_ENTITY_TEXT_ATTRIBUTE_ID');
			$table->smallInteger('store_id')->unsigned()->index('IDX_EAV_ENTITY_TEXT_STORE_ID');
			$table->integer('entity_id')->unsigned()->index('IDX_EAV_ENTITY_TEXT_ENTITY_ID');
			$table->text('value', 65535);
			$table->unique(['entity_id','attribute_id','store_id'], 'UNQ_EAV_ENTITY_TEXT_ENTITY_ID_ATTRIBUTE_ID_STORE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('eav_entity_text');
	}

}
