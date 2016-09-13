<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayAccountPolicyTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_account_policy', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('account_id')->unsigned()->index('account_id');
			$table->integer('marketplace_id')->unsigned()->index('marketplace_id');
			$table->boolean('type')->index('type');
			$table->string('api_name')->index('api_name');
			$table->string('api_identifier')->index('api_identifier');
			$table->text('api_info', 65535);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_ebay_account_policy');
	}

}
