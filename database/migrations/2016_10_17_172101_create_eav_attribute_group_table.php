<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateEavAttributeGroupTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('eav_attribute_group', function(Blueprint $table)
		{
			$table->smallInteger('attribute_group_id', true)->unsigned();
			$table->smallInteger('attribute_set_id')->unsigned()->default(0);
			$table->string('attribute_group_name');
			$table->smallInteger('sort_order')->default(0);
			$table->smallInteger('default_id')->unsigned()->nullable()->default(0);
			$table->unique(['attribute_set_id','attribute_group_name'], 'UNQ_EAV_ATTRIBUTE_GROUP_ATTRIBUTE_SET_ID_ATTRIBUTE_GROUP_NAME');
			$table->index(['attribute_set_id','sort_order'], 'IDX_EAV_ATTRIBUTE_GROUP_ATTRIBUTE_SET_ID_SORT_ORDER');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('eav_attribute_group');
	}

}
