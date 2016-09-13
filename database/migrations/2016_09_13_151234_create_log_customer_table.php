<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateLogCustomerTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('log_customer', function(Blueprint $table)
		{
			$table->increments('log_id');
			$table->bigInteger('visitor_id')->unsigned()->nullable()->index('IDX_LOG_CUSTOMER_VISITOR_ID');
			$table->integer('customer_id')->default(0);
			$table->timestamp('login_at')->default(DB::raw('CURRENT_TIMESTAMP'));
			$table->dateTime('logout_at')->nullable();
			$table->smallInteger('store_id')->unsigned();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('log_customer');
	}

}
