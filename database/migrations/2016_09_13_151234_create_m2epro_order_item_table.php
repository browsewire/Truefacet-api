<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproOrderItemTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_order_item', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('order_id')->unsigned()->index('order_id');
			$table->integer('product_id')->unsigned()->nullable()->index('product_id');
			$table->text('product_details', 65535)->nullable();
			$table->string('component_mode', 10)->nullable()->index('component_mode');
			$table->integer('qty_reserved')->unsigned()->nullable()->default(0);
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
		Schema::drop('m2epro_order_item');
	}

}
