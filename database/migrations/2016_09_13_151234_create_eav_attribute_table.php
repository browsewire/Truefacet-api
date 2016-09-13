<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateEavAttributeTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('eav_attribute', function(Blueprint $table)
		{
			$table->smallInteger('attribute_id', true)->unsigned();
			$table->smallInteger('entity_type_id')->unsigned()->default(0)->index('IDX_EAV_ATTRIBUTE_ENTITY_TYPE_ID');
			$table->string('attribute_code');
			$table->string('attribute_model')->nullable();
			$table->string('backend_model')->nullable();
			$table->string('backend_type', 8)->default('static');
			$table->string('backend_table')->nullable();
			$table->string('frontend_model')->nullable();
			$table->string('frontend_input', 50)->nullable();
			$table->string('frontend_label')->nullable();
			$table->string('frontend_class')->nullable();
			$table->string('source_model')->nullable();
			$table->smallInteger('is_required')->unsigned()->default(0);
			$table->smallInteger('is_user_defined')->unsigned()->default(0);
			$table->text('default_value', 65535)->nullable();
			$table->smallInteger('is_unique')->unsigned()->default(0);
			$table->string('note')->nullable();
			$table->unique(['entity_type_id','attribute_code'], 'UNQ_EAV_ATTRIBUTE_ENTITY_TYPE_ID_ATTRIBUTE_CODE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('eav_attribute');
	}

}
