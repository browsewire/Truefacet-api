<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCustomerpartnerEntityTextTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('customerpartner_entity_text', function(Blueprint $table)
		{
			$table->integer('value_id', true);
			$table->smallInteger('entity_type_id')->unsigned()->default(0)->index('FK_CUSTOMERPARTNER_TEXT_ENTITY_TYPE');
			$table->smallInteger('attribute_id')->unsigned()->default(0)->index('FK_CUSTOMERPARTNER_TEXT_ATTRIBUTE');
			$table->integer('entity_id')->unsigned()->default(0)->index('FK_CUSTOMERPARTNER_TEXT_ENTITY');
			$table->text('value', 65535);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('customerpartner_entity_text');
	}

}
