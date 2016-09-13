<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateNewsletterProblemTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('newsletter_problem', function(Blueprint $table)
		{
			$table->increments('problem_id');
			$table->integer('subscriber_id')->unsigned()->nullable()->index('IDX_NEWSLETTER_PROBLEM_SUBSCRIBER_ID');
			$table->integer('queue_id')->unsigned()->default(0)->index('IDX_NEWSLETTER_PROBLEM_QUEUE_ID');
			$table->integer('problem_error_code')->unsigned()->nullable()->default(0);
			$table->string('problem_error_text', 200)->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('newsletter_problem');
	}

}
