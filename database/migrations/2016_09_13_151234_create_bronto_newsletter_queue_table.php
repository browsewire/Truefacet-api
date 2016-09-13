<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateBrontoNewsletterQueueTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('bronto_newsletter_queue', function(Blueprint $table)
		{
			$table->integer('queue_id', true);
			$table->integer('subscriber_id');
			$table->boolean('store');
			$table->string('status', 32);
			$table->string('message_preference', 16);
			$table->string('source', 16);
			$table->boolean('imported')->default(0);
			$table->timestamps();
			$table->string('subscriber_email');
			$table->string('bronto_suppressed')->nullable();
			$table->primary(['subscriber_id','store']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('bronto_newsletter_queue');
	}

}
