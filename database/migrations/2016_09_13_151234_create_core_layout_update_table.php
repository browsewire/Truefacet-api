<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCoreLayoutUpdateTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('core_layout_update', function(Blueprint $table)
		{
			$table->increments('layout_update_id');
			$table->string('handle')->nullable()->index('IDX_CORE_LAYOUT_UPDATE_HANDLE');
			$table->text('xml', 65535)->nullable();
			$table->smallInteger('sort_order')->default(0);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('core_layout_update');
	}

}
