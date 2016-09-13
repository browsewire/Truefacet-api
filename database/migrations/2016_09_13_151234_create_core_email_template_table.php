<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCoreEmailTemplateTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('core_email_template', function(Blueprint $table)
		{
			$table->increments('template_id');
			$table->string('template_code', 150)->unique('UNQ_CORE_EMAIL_TEMPLATE_TEMPLATE_CODE');
			$table->text('template_text', 65535);
			$table->text('template_styles', 65535)->nullable();
			$table->integer('template_type')->unsigned()->nullable();
			$table->string('template_subject', 200);
			$table->string('template_sender_name', 200)->nullable();
			$table->string('template_sender_email', 200)->nullable();
			$table->dateTime('added_at')->nullable()->index('IDX_CORE_EMAIL_TEMPLATE_ADDED_AT');
			$table->dateTime('modified_at')->nullable()->index('IDX_CORE_EMAIL_TEMPLATE_MODIFIED_AT');
			$table->string('orig_template_code', 200)->nullable();
			$table->text('orig_template_variables', 65535)->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('core_email_template');
	}

}
