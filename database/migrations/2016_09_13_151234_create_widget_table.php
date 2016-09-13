<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateWidgetTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('widget', function(Blueprint $table)
		{
			$table->increments('widget_id');
			$table->string('widget_code')->nullable()->index('IDX_WIDGET_WIDGET_CODE');
			$table->string('widget_type')->nullable();
			$table->text('parameters', 65535)->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('widget');
	}

}
