<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayFeedbackTemplateTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_feedback_template', function(Blueprint $table)
		{
			$table->integer('id', true);
			$table->integer('account_id')->unsigned()->index('account_id');
			$table->text('body', 65535);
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
		Schema::drop('m2epro_ebay_feedback_template');
	}

}
