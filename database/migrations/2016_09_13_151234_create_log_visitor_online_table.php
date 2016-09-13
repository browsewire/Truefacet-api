<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateLogVisitorOnlineTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('log_visitor_online', function(Blueprint $table)
		{
			$table->bigInteger('visitor_id', true)->unsigned();
			$table->string('visitor_type', 1)->index('IDX_LOG_VISITOR_ONLINE_VISITOR_TYPE');
			$table->bigInteger('remote_addr');
			$table->dateTime('first_visit_at')->nullable();
			$table->dateTime('last_visit_at')->nullable();
			$table->integer('customer_id')->unsigned()->nullable()->index('IDX_LOG_VISITOR_ONLINE_CUSTOMER_ID');
			$table->string('last_url')->nullable();
			$table->index(['first_visit_at','last_visit_at'], 'IDX_LOG_VISITOR_ONLINE_FIRST_VISIT_AT_LAST_VISIT_AT');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('log_visitor_online');
	}

}
