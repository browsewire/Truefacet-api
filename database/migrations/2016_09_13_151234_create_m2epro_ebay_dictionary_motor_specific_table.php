<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayDictionaryMotorSpecificTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_dictionary_motor_specific', function(Blueprint $table)
		{
			$table->increments('id');
			$table->string('epid')->index('epid');
			$table->boolean('product_type')->default(0)->index('product_type');
			$table->string('make')->index('make');
			$table->string('model')->index('model');
			$table->smallInteger('year')->unsigned()->index('year');
			$table->string('trim')->nullable()->index('trim');
			$table->string('engine')->nullable()->index('engine');
			$table->string('submodel')->nullable()->index('submodel');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_ebay_dictionary_motor_specific');
	}

}
