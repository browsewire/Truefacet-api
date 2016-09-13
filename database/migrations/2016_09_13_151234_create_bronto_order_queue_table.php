<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateBrontoOrderQueueTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('bronto_order_queue', function(Blueprint $table)
		{
			$table->integer('queue_id', true);
			$table->integer('order_id')->unsigned();
			$table->integer('quote_id')->unsigned()->index('IDX_BRONTO_ORDER_QUEUE_QUOTE_ID');
			$table->smallInteger('store_id')->unsigned()->index('IDX_BRONTO_ORDER_QUEUE_STORE_ID');
			$table->string('bronto_tid')->nullable();
			$table->dateTime('bronto_imported')->nullable()->index('IDX_BRONTO_ORDER_QUEUE_BRONTO_IMPORTED');
			$table->timestamps();
			$table->string('bronto_suppressed')->nullable();
			$table->primary(['order_id','store_id','quote_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('bronto_order_queue');
	}

}
