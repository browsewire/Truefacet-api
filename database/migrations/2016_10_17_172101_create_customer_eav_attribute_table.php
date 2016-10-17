<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCustomerEavAttributeTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('customer_eav_attribute', function(Blueprint $table)
		{
			$table->smallInteger('attribute_id')->unsigned()->primary();
			$table->smallInteger('is_visible')->unsigned()->default(1);
			$table->string('input_filter')->nullable();
			$table->smallInteger('multiline_count')->unsigned()->default(1);
			$table->text('validate_rules', 65535)->nullable();
			$table->smallInteger('is_system')->unsigned()->default(0);
			$table->integer('sort_order')->unsigned()->default(0);
			$table->string('data_model')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('customer_eav_attribute');
	}

}
