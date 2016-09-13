<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesFlatOrderStatusHistoryTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_flat_order_status_history', function(Blueprint $table)
		{
			$table->increments('entity_id');
			$table->integer('parent_id')->unsigned()->index('IDX_SALES_FLAT_ORDER_STATUS_HISTORY_PARENT_ID');
			$table->integer('is_customer_notified')->nullable();
			$table->smallInteger('is_visible_on_front')->unsigned();
			$table->text('comment', 65535)->nullable();
			$table->string('status', 32)->nullable();
			$table->dateTime('created_at')->nullable()->index('IDX_SALES_FLAT_ORDER_STATUS_HISTORY_CREATED_AT');
			$table->string('entity_name', 32)->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sales_flat_order_status_history');
	}

}
