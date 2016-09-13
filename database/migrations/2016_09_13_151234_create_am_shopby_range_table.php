<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateAmShopbyRangeTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('am_shopby_range', function(Blueprint $table)
		{
			$table->increments('range_id');
			$table->integer('price_frm')->unsigned();
			$table->integer('price_to')->unsigned();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('am_shopby_range');
	}

}
