<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateEavFormTypeEntityTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('eav_form_type_entity', function(Blueprint $table)
		{
			$table->smallInteger('type_id')->unsigned()->default(0);
			$table->smallInteger('entity_type_id')->unsigned()->default(0)->index('IDX_EAV_FORM_TYPE_ENTITY_ENTITY_TYPE_ID');
			$table->primary(['type_id','entity_type_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('eav_form_type_entity');
	}

}
