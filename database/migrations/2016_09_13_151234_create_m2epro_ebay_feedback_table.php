<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayFeedbackTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_feedback', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('account_id')->unsigned()->index('account_id');
			$table->decimal('ebay_item_id', 20, 0)->unsigned()->index('ebay_item_id');
			$table->string('ebay_item_title');
			$table->string('ebay_transaction_id', 20)->index('ebay_transaction_id');
			$table->string('buyer_name', 200);
			$table->decimal('buyer_feedback_id', 20, 0)->unsigned()->index('buyer_feedback_id');
			$table->string('buyer_feedback_text');
			$table->dateTime('buyer_feedback_date');
			$table->string('buyer_feedback_type', 20);
			$table->decimal('seller_feedback_id', 20, 0)->unsigned()->index('seller_feedback_id');
			$table->string('seller_feedback_text');
			$table->dateTime('seller_feedback_date');
			$table->string('seller_feedback_type', 20);
			$table->dateTime('last_response_attempt_date')->nullable();
			$table->dateTime('update_date')->nullable();
			$table->dateTime('create_date')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_ebay_feedback');
	}

}
