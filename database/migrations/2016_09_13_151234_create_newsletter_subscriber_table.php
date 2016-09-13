<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateNewsletterSubscriberTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('newsletter_subscriber', function(Blueprint $table)
		{
			$table->increments('subscriber_id');
			$table->smallInteger('store_id')->unsigned()->nullable()->default(0)->index('IDX_NEWSLETTER_SUBSCRIBER_STORE_ID');
			$table->dateTime('change_status_at')->nullable();
			$table->integer('customer_id')->unsigned()->default(0)->index('IDX_NEWSLETTER_SUBSCRIBER_CUSTOMER_ID');
			$table->string('subscriber_email', 150);
			$table->integer('subscriber_status')->default(0);
			$table->string('subscriber_confirm_code', 32)->nullable()->default('NULL');
			$table->string('subscriber_source', 100)->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('newsletter_subscriber');
	}

}
