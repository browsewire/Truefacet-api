<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateEavEntityTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('eav_entity', function(Blueprint $table)
		{
			$table->increments('entity_id');
			$table->smallInteger('entity_type_id')->unsigned()->default(0)->index('IDX_EAV_ENTITY_ENTITY_TYPE_ID');
			$table->smallInteger('attribute_set_id')->unsigned()->default(0);
			$table->string('increment_id', 50);
			$table->integer('parent_id')->unsigned()->default(0);
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_EAV_ENTITY_STORE_ID');
			$table->timestamps();
			$table->smallInteger('is_active')->unsigned()->default(1);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('eav_entity');
	}

}
