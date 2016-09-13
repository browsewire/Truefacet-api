<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateEavFormElementTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('eav_form_element', function(Blueprint $table)
		{
			$table->increments('element_id');
			$table->smallInteger('type_id')->unsigned()->default(0)->index('IDX_EAV_FORM_ELEMENT_TYPE_ID');
			$table->smallInteger('fieldset_id')->unsigned()->nullable()->index('IDX_EAV_FORM_ELEMENT_FIELDSET_ID');
			$table->smallInteger('attribute_id')->unsigned()->default(0)->index('IDX_EAV_FORM_ELEMENT_ATTRIBUTE_ID');
			$table->integer('sort_order')->default(0);
			$table->unique(['type_id','attribute_id'], 'UNQ_EAV_FORM_ELEMENT_TYPE_ID_ATTRIBUTE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('eav_form_element');
	}

}
