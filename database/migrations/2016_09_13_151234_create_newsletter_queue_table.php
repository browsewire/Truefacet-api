<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateNewsletterQueueTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('newsletter_queue', function(Blueprint $table)
		{
			$table->increments('queue_id');
			$table->integer('template_id')->unsigned()->default(0)->index('IDX_NEWSLETTER_QUEUE_TEMPLATE_ID');
			$table->integer('newsletter_type')->nullable();
			$table->text('newsletter_text', 65535)->nullable();
			$table->text('newsletter_styles', 65535)->nullable();
			$table->string('newsletter_subject', 200)->nullable();
			$table->string('newsletter_sender_name', 200)->nullable();
			$table->string('newsletter_sender_email', 200)->nullable();
			$table->integer('queue_status')->unsigned()->default(0);
			$table->dateTime('queue_start_at')->nullable();
			$table->dateTime('queue_finish_at')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('newsletter_queue');
	}

}
