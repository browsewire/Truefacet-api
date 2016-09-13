<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCustomerpartnerAuxTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('customerpartner_aux', function(Blueprint $table)
		{
			$table->integer('id', true);
			$table->integer('product_id');
			$table->integer('order_id');
			$table->integer('real_order_id')->unique('real_order_id');
			$table->integer('quantity');
			$table->decimal('percent', 10);
			$table->decimal('amount_earned', 10);
			$table->decimal('amount_owed', 10);
			$table->dateTime('cleared_at');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('customerpartner_aux');
	}

}
