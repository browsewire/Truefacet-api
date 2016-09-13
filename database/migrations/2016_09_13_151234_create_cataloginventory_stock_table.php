<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCataloginventoryStockTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('cataloginventory_stock', function(Blueprint $table)
		{
			$table->smallInteger('stock_id', true)->unsigned();
			$table->string('stock_name')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('cataloginventory_stock');
	}

}
