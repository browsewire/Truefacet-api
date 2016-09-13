<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCustomerpartnerEntityVarcharTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('customerpartner_entity_varchar', function(Blueprint $table)
		{
			$table->integer('value_id', true);
			$table->smallInteger('entity_type_id')->unsigned()->default(0)->index('FK_CUSTOMERPARTNER_VARCHAR_ENTITY_TYPE');
			$table->smallInteger('attribute_id')->unsigned()->default(0)->index('FK_CUSTOMERPARTNER_VARCHAR_ATTRIBUTE');
			$table->integer('entity_id')->unsigned()->default(0)->index('FK_CUSTOMERPARTNER_VARCHAR_ENTITY');
			$table->string('value')->default('');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('customerpartner_entity_varchar');
	}

}
