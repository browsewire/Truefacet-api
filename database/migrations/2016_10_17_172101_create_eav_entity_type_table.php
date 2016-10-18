<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateEavEntityTypeTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('eav_entity_type', function(Blueprint $table)
		{
			$table->smallInteger('entity_type_id', true)->unsigned();
			$table->string('entity_type_code', 50)->index('IDX_EAV_ENTITY_TYPE_ENTITY_TYPE_CODE');
			$table->string('entity_model');
			$table->string('attribute_model')->nullable();
			$table->string('entity_table')->nullable();
			$table->string('value_table_prefix')->nullable();
			$table->string('entity_id_field')->nullable();
			$table->smallInteger('is_data_sharing')->unsigned()->default(1);
			$table->string('data_sharing_key', 100)->nullable()->default('default');
			$table->smallInteger('default_attribute_set_id')->unsigned()->default(0);
			$table->string('increment_model')->nullable()->default('');
			$table->smallInteger('increment_per_store')->unsigned()->default(0);
			$table->smallInteger('increment_pad_length')->unsigned()->default(8);
			$table->string('increment_pad_char', 1)->default('0');
			$table->string('additional_attribute_table')->nullable()->default('');
			$table->string('entity_attribute_collection')->nullable()->default('');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('eav_entity_type');
	}

}
