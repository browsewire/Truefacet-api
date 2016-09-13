<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateEavFormFieldsetTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('eav_form_fieldset', function(Blueprint $table)
		{
			$table->smallInteger('fieldset_id', true)->unsigned();
			$table->smallInteger('type_id')->unsigned()->default(0)->index('IDX_EAV_FORM_FIELDSET_TYPE_ID');
			$table->string('code', 64);
			$table->integer('sort_order')->default(0);
			$table->unique(['type_id','code'], 'UNQ_EAV_FORM_FIELDSET_TYPE_ID_CODE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('eav_form_fieldset');
	}

}
