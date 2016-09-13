<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateMyboxPriceHandbagsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('mybox_price_handbags', function(Blueprint $table)
		{
			$table->integer('id', true);
			$table->string('brand');
			$table->integer('brand_percent');
			$table->integer('nw_percent');
			$table->integer('ex_percent');
			$table->integer('vg_percent');
			$table->integer('gd_percent');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('mybox_price_handbags');
	}

}
