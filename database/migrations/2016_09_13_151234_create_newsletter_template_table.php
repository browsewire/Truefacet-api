<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateNewsletterTemplateTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('newsletter_template', function(Blueprint $table)
		{
			$table->increments('template_id');
			$table->string('template_code', 150)->nullable();
			$table->text('template_text', 65535)->nullable();
			$table->text('template_text_preprocessed', 65535)->nullable();
			$table->text('template_styles', 65535)->nullable();
			$table->integer('template_type')->unsigned()->nullable();
			$table->string('template_subject', 200)->nullable();
			$table->string('template_sender_name', 200)->nullable();
			$table->string('template_sender_email', 200)->nullable();
			$table->smallInteger('template_actual')->unsigned()->nullable()->default(1)->index('IDX_NEWSLETTER_TEMPLATE_TEMPLATE_ACTUAL');
			$table->dateTime('added_at')->nullable()->index('IDX_NEWSLETTER_TEMPLATE_ADDED_AT');
			$table->dateTime('modified_at')->nullable()->index('IDX_NEWSLETTER_TEMPLATE_MODIFIED_AT');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('newsletter_template');
	}

}
