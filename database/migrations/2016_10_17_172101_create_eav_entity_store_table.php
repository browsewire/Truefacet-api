<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateEavEntityStoreTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('eav_entity_store', function(Blueprint $table)
		{
			$table->increments('entity_store_id');
			$table->smallInteger('entity_type_id')->unsigned()->default(0)->index('IDX_EAV_ENTITY_STORE_ENTITY_TYPE_ID');
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_EAV_ENTITY_STORE_STORE_ID');
			$table->string('increment_prefix', 20)->nullable();
			$table->string('increment_last_id', 50)->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('eav_entity_store');
	}

}
