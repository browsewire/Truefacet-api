<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCustomerAddressEntityDecimalTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('customer_address_entity_decimal', function(Blueprint $table)
		{
			$table->integer('value_id', true);
			$table->smallInteger('entity_type_id')->unsigned()->default(0)->index('IDX_CUSTOMER_ADDRESS_ENTITY_DECIMAL_ENTITY_TYPE_ID');
			$table->smallInteger('attribute_id')->unsigned()->default(0)->index('IDX_CUSTOMER_ADDRESS_ENTITY_DECIMAL_ATTRIBUTE_ID');
			$table->integer('entity_id')->unsigned()->default(0)->index('IDX_CUSTOMER_ADDRESS_ENTITY_DECIMAL_ENTITY_ID');
			$table->decimal('value', 12, 4)->default(0.0000);
			$table->unique(['entity_id','attribute_id'], 'UNQ_CUSTOMER_ADDRESS_ENTITY_DECIMAL_ENTITY_ID_ATTRIBUTE_ID');
			$table->index(['entity_id','attribute_id','value'], 'IDX_CUSTOMER_ADDRESS_ENTITY_DECIMAL_ENTITY_ID_ATTRIBUTE_ID_VALUE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('customer_address_entity_decimal');
	}

}
