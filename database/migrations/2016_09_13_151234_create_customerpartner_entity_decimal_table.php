<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCustomerpartnerEntityDecimalTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('customerpartner_entity_decimal', function(Blueprint $table)
		{
			$table->integer('value_id', true);
			$table->smallInteger('entity_type_id')->unsigned()->default(0)->index('FK_CUSTOMERPARTNER_DECIMAL_ENTITY_TYPE');
			$table->smallInteger('attribute_id')->unsigned()->default(0)->index('FK_CUSTOMERPARTNER_DECIMAL_ATTRIBUTE');
			$table->integer('entity_id')->unsigned()->default(0)->index('FK_CUSTOMERPARTNER_DECIMAL_ENTITY');
			$table->decimal('value', 12, 4)->default(0.0000);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('customerpartner_entity_decimal');
	}

}
