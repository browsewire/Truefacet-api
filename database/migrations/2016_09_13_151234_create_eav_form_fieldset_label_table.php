<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateEavFormFieldsetLabelTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('eav_form_fieldset_label', function(Blueprint $table)
		{
			$table->smallInteger('fieldset_id')->unsigned()->default(0)->index('IDX_EAV_FORM_FIELDSET_LABEL_FIELDSET_ID');
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_EAV_FORM_FIELDSET_LABEL_STORE_ID');
			$table->string('label');
			$table->primary(['fieldset_id','store_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('eav_form_fieldset_label');
	}

}
