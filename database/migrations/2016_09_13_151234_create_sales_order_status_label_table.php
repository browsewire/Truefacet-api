<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesOrderStatusLabelTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_order_status_label', function(Blueprint $table)
		{
			$table->string('status', 32);
			$table->smallInteger('store_id')->unsigned()->index('IDX_SALES_ORDER_STATUS_LABEL_STORE_ID');
			$table->string('label', 128);
			$table->primary(['status','store_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sales_order_status_label');
	}

}
