<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateEavEntityAttributeTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('eav_entity_attribute', function(Blueprint $table)
		{
			$table->increments('entity_attribute_id');
			$table->smallInteger('entity_type_id')->unsigned()->default(0);
			$table->smallInteger('attribute_set_id')->unsigned()->default(0);
			$table->smallInteger('attribute_group_id')->unsigned()->default(0);
			$table->smallInteger('attribute_id')->unsigned()->default(0)->index('IDX_EAV_ENTITY_ATTRIBUTE_ATTRIBUTE_ID');
			$table->smallInteger('sort_order')->default(0);
			$table->unique(['attribute_set_id','attribute_id'], 'UNQ_EAV_ENTITY_ATTRIBUTE_ATTRIBUTE_SET_ID_ATTRIBUTE_ID');
			$table->unique(['attribute_group_id','attribute_id'], 'UNQ_EAV_ENTITY_ATTRIBUTE_ATTRIBUTE_GROUP_ID_ATTRIBUTE_ID');
			$table->index(['attribute_set_id','sort_order'], 'IDX_EAV_ENTITY_ATTRIBUTE_ATTRIBUTE_SET_ID_SORT_ORDER');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('eav_entity_attribute');
	}

}
