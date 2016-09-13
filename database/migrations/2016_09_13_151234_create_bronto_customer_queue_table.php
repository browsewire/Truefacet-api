<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateBrontoCustomerQueueTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('bronto_customer_queue', function(Blueprint $table)
		{
			$table->integer('queue_id', true);
			$table->integer('customer_id')->unsigned();
			$table->smallInteger('store_id')->unsigned()->index('IDX_BRONTO_CUSTOMER_QUEUE_STORE_ID');
			$table->dateTime('bronto_imported')->nullable()->index('IDX_BRONTO_CUSTOMER_QUEUE_BRONTO_IMPORTED');
			$table->timestamps();
			$table->string('bronto_suppressed')->nullable();
			$table->primary(['customer_id','store_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('bronto_customer_queue');
	}

}
