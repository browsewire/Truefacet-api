<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesOrderStatusStateTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_order_status_state', function(Blueprint $table)
		{
			$table->string('status', 32);
			$table->string('state', 32);
			$table->smallInteger('is_default')->unsigned();
			$table->primary(['status','state']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sales_order_status_state');
	}

}
