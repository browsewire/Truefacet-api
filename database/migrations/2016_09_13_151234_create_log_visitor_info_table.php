<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateLogVisitorInfoTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('log_visitor_info', function(Blueprint $table)
		{
			$table->bigInteger('visitor_id')->unsigned()->default(0)->primary();
			$table->string('http_referer')->nullable();
			$table->string('https_user_agent')->nullable();
			$table->string('https_accept_charset')->nullable();
			$table->string('https_accept_language')->nullable();
			$table->bigInteger('server_addr')->nullable();
			$table->bigInteger('remote_addr')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('log_visitor_info');
	}

}
