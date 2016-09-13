<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateLogUrlTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('log_url', function(Blueprint $table)
		{
			$table->bigInteger('url_id')->unsigned()->default(0)->primary();
			$table->bigInteger('visitor_id')->unsigned()->nullable()->index('IDX_LOG_URL_VISITOR_ID');
			$table->timestamp('visit_time')->default(DB::raw('CURRENT_TIMESTAMP'));
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('log_url');
	}

}
