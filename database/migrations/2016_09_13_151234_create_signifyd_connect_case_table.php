<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSignifydConnectCaseTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('signifyd_connect_case', function(Blueprint $table)
		{
			$table->string('order_increment')->primary();
			$table->string('signifyd_status', 64)->default('PENDING');
			$table->string('code');
			$table->float('score', 10, 0)->nullable();
			$table->string('guarantee', 64)->default('N/A');
			$table->text('entries', 65535);
			$table->string('transaction_id', 64)->nullable();
			$table->dateTime('created')->nullable();
			$table->dateTime('updated')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('signifyd_connect_case');
	}

}
