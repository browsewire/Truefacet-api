<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayDictionaryMotorKtypeTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_dictionary_motor_ktype', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('marketplace_id')->unsigned()->index('marketplace_id');
			$table->integer('ktype')->unsigned()->index('ktype');
			$table->string('make')->nullable()->index('make');
			$table->string('model')->nullable()->index('model');
			$table->string('variant')->nullable()->index('variant');
			$table->string('body_style')->nullable()->index('body_style');
			$table->string('type')->nullable()->index('type');
			$table->integer('from_year')->nullable()->index('from_year');
			$table->integer('to_year')->nullable()->index('to_year');
			$table->string('engine')->nullable()->index('engine');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_ebay_dictionary_motor_ktype');
	}

}
