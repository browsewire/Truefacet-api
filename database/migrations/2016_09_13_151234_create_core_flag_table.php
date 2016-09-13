<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCoreFlagTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('core_flag', function(Blueprint $table)
		{
			$table->increments('flag_id');
			$table->string('flag_code');
			$table->smallInteger('state')->unsigned()->default(0);
			$table->text('flag_data', 65535)->nullable();
			$table->timestamp('last_update')->default(DB::raw('CURRENT_TIMESTAMP'))->index('IDX_CORE_FLAG_LAST_UPDATE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('core_flag');
	}

}
