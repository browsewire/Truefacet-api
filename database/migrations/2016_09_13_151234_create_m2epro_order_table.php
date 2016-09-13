<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproOrderTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_order', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('account_id')->unsigned()->index('account_id');
			$table->integer('marketplace_id')->unsigned()->nullable()->index('marketplace_id');
			$table->integer('magento_order_id')->unsigned()->nullable()->index('magento_order_id');
			$table->integer('store_id')->unsigned()->nullable();
			$table->boolean('reservation_state')->nullable()->default(0)->index('reservation_state');
			$table->dateTime('reservation_start_date')->nullable();
			$table->string('component_mode', 10)->nullable()->index('component_mode');
			$table->dateTime('update_date')->nullable();
			$table->dateTime('create_date')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_order');
	}

}
