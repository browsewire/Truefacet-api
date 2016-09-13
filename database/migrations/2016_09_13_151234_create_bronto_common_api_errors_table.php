<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateBrontoCommonApiErrorsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('bronto_common_api_errors', function(Blueprint $table)
		{
			$table->integer('error_id', true);
			$table->string('email_class', 100)->nullable();
			$table->text('object', 16777215);
			$table->smallInteger('attempts')->index('IDX_BRONTO_ERROR_ATTEMPT');
			$table->dateTime('last_attempt')->index('IDX_BRONTO_ERROR_TIMESTAMP');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('bronto_common_api_errors');
	}

}
