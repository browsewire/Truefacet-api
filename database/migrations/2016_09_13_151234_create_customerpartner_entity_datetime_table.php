<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCustomerpartnerEntityDatetimeTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('customerpartner_entity_datetime', function(Blueprint $table)
		{
			$table->integer('value_id', true);
			$table->smallInteger('entity_type_id')->unsigned()->default(0)->index('FK_CUSTOMERPARTNER_DATETIME_ENTITY_TYPE');
			$table->smallInteger('attribute_id')->unsigned()->default(0)->index('FK_CUSTOMERPARTNER_DATETIME_ATTRIBUTE');
			$table->integer('entity_id')->unsigned()->default(0)->index('FK_CUSTOMERPARTNER_DATETIME_ENTITY');
			$table->dateTime('value')->default('0000-00-00 00:00:00');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('customerpartner_entity_datetime');
	}

}
