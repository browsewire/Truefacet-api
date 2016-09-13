<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateWidgetInstancePageLayoutTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('widget_instance_page_layout', function(Blueprint $table)
		{
			$table->integer('page_id')->unsigned()->default(0)->index('IDX_WIDGET_INSTANCE_PAGE_LAYOUT_PAGE_ID');
			$table->integer('layout_update_id')->unsigned()->default(0)->index('IDX_WIDGET_INSTANCE_PAGE_LAYOUT_LAYOUT_UPDATE_ID');
			$table->unique(['layout_update_id','page_id'], 'UNQ_WIDGET_INSTANCE_PAGE_LAYOUT_LAYOUT_UPDATE_ID_PAGE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('widget_instance_page_layout');
	}

}
