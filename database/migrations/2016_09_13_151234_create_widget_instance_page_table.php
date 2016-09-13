<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateWidgetInstancePageTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('widget_instance_page', function(Blueprint $table)
		{
			$table->increments('page_id');
			$table->integer('instance_id')->unsigned()->default(0)->index('IDX_WIDGET_INSTANCE_PAGE_INSTANCE_ID');
			$table->string('page_group', 25)->nullable();
			$table->string('layout_handle')->nullable();
			$table->string('block_reference')->nullable();
			$table->string('page_for', 25)->nullable();
			$table->text('entities', 65535)->nullable();
			$table->string('page_template')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('widget_instance_page');
	}

}
