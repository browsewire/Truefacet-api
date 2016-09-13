<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateNewsletterQueueLinkTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('newsletter_queue_link', function(Blueprint $table)
		{
			$table->increments('queue_link_id');
			$table->integer('queue_id')->unsigned()->default(0)->index('IDX_NEWSLETTER_QUEUE_LINK_QUEUE_ID');
			$table->integer('subscriber_id')->unsigned()->default(0)->index('IDX_NEWSLETTER_QUEUE_LINK_SUBSCRIBER_ID');
			$table->dateTime('letter_sent_at')->nullable();
			$table->index(['queue_id','letter_sent_at'], 'IDX_NEWSLETTER_QUEUE_LINK_QUEUE_ID_LETTER_SENT_AT');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('newsletter_queue_link');
	}

}
