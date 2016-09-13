<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateWidgetInstanceTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('widget_instance', function(Blueprint $table)
		{
			$table->increments('instance_id');
			$table->string('instance_type')->nullable();
			$table->string('package_theme')->nullable();
			$table->string('title')->nullable();
			$table->string('store_ids')->default('0');
			$table->text('widget_parameters', 65535)->nullable();
			$table->smallInteger('sort_order')->unsigned()->default(0);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('widget_instance');
	}

}
