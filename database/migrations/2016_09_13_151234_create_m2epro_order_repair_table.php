<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproOrderRepairTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_order_repair', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('product_id')->unsigned()->index('product_id');
			$table->text('input_data', 65535)->nullable();
			$table->text('output_data', 65535)->nullable();
			$table->boolean('type')->default(0);
			$table->string('hash', 50)->nullable()->index('hash');
			$table->string('component', 10)->index('component');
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
		Schema::drop('m2epro_order_repair');
	}

}
