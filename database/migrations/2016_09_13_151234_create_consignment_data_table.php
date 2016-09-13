<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateConsignmentDataTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('consignment_data', function(Blueprint $table)
		{
			$table->integer('id', true);
			$table->string('emailid', 20);
			$table->string('firstname', 30);
			$table->string('lastname', 30);
			$table->string('address1', 100);
			$table->string('address2', 100);
			$table->string('country', 20);
			$table->string('city', 20);
			$table->string('state', 20);
			$table->integer('zipcode');
			$table->integer('phone');
			$table->string('brand_detail', 1000);
			$table->string('noofproduct', 100);
			$table->enum('status', array('0','1'));
			$table->dateTime('created_date')->nullable();
			$table->string('img_name')->nullable();
			$table->string('brand_name')->nullable();
			$table->string('utm_data')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('consignment_data');
	}

}
