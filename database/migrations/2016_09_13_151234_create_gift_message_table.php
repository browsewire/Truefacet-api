<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateGiftMessageTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('gift_message', function(Blueprint $table)
		{
			$table->increments('gift_message_id');
			$table->integer('customer_id')->unsigned()->default(0);
			$table->string('sender')->nullable();
			$table->string('recipient')->nullable();
			$table->text('message', 65535)->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('gift_message');
	}

}
