<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateDesignChangeTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('design_change', function(Blueprint $table)
		{
			$table->integer('design_change_id', true);
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_DESIGN_CHANGE_STORE_ID');
			$table->string('design')->nullable();
			$table->date('date_from')->nullable();
			$table->date('date_to')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('design_change');
	}

}
