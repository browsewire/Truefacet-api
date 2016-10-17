<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateEavAttributeLabelTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('eav_attribute_label', function(Blueprint $table)
		{
			$table->increments('attribute_label_id');
			$table->smallInteger('attribute_id')->unsigned()->default(0)->index('IDX_EAV_ATTRIBUTE_LABEL_ATTRIBUTE_ID');
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_EAV_ATTRIBUTE_LABEL_STORE_ID');
			$table->string('value');
			$table->index(['attribute_id','store_id'], 'IDX_EAV_ATTRIBUTE_LABEL_ATTRIBUTE_ID_STORE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('eav_attribute_label');
	}

}
