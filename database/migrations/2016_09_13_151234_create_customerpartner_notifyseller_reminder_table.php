<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCustomerpartnerNotifysellerReminderTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('customerpartner_notifyseller_reminder', function(Blueprint $table)
		{
			$table->integer('id', true);
			$table->integer('order_id')->nullable();
			$table->integer('product_id')->nullable();
			$table->integer('seller_id')->nullable();
			$table->integer('status')->nullable();
			$table->timestamps();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('customerpartner_notifyseller_reminder');
	}

}
