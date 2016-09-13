<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateBrontoCommonApiSendQueueTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('bronto_common_api_send_queue', function(Blueprint $table)
		{
			$table->integer('queue_id', true);
			$table->integer('store_id')->default(1)->index('IDX_BRONTO_SEND_QUEUE_STORE');
			$table->string('email_class', 100);
			$table->text('email_data', 16777215);
			$table->smallInteger('holding')->default(0)->index('IDX_BRONTO_SEND_QUEUE_HOLDING');
			$table->dateTime('created_at')->index('IDX_BRONTO_SEND_QUEUE_TIMESTAMP');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('bronto_common_api_send_queue');
	}

}
