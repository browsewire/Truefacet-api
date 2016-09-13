<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateEavFormTypeTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('eav_form_type', function(Blueprint $table)
		{
			$table->smallInteger('type_id', true)->unsigned();
			$table->string('code', 64);
			$table->string('label');
			$table->smallInteger('is_system')->unsigned()->default(0);
			$table->string('theme', 64)->nullable();
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_EAV_FORM_TYPE_STORE_ID');
			$table->unique(['code','theme','store_id'], 'UNQ_EAV_FORM_TYPE_CODE_THEME_STORE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('eav_form_type');
	}

}
