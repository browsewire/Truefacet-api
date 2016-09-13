<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesRecurringProfileOrderTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_recurring_profile_order', function(Blueprint $table)
		{
			$table->increments('link_id');
			$table->integer('profile_id')->unsigned();
			$table->integer('order_id')->unsigned()->index('IDX_SALES_RECURRING_PROFILE_ORDER_ORDER_ID');
			$table->unique(['profile_id','order_id'], 'UNQ_SALES_RECURRING_PROFILE_ORDER_PROFILE_ID_ORDER_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sales_recurring_profile_order');
	}

}
