<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateEavAttributeSetTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('eav_attribute_set', function(Blueprint $table)
		{
			$table->smallInteger('attribute_set_id', true)->unsigned();
			$table->smallInteger('entity_type_id')->unsigned()->default(0);
			$table->string('attribute_set_name');
			$table->smallInteger('sort_order')->default(0);
			$table->unique(['entity_type_id','attribute_set_name'], 'UNQ_EAV_ATTRIBUTE_SET_ENTITY_TYPE_ID_ATTRIBUTE_SET_NAME');
			$table->index(['entity_type_id','sort_order'], 'IDX_EAV_ATTRIBUTE_SET_ENTITY_TYPE_ID_SORT_ORDER');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('eav_attribute_set');
	}

}
