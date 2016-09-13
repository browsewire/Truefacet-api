<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCustomerAddressEntityVarcharTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('customer_address_entity_varchar', function(Blueprint $table)
		{
			$table->integer('value_id', true);
			$table->smallInteger('entity_type_id')->unsigned()->default(0)->index('IDX_CUSTOMER_ADDRESS_ENTITY_VARCHAR_ENTITY_TYPE_ID');
			$table->smallInteger('attribute_id')->unsigned()->default(0)->index('IDX_CUSTOMER_ADDRESS_ENTITY_VARCHAR_ATTRIBUTE_ID');
			$table->integer('entity_id')->unsigned()->default(0)->index('IDX_CUSTOMER_ADDRESS_ENTITY_VARCHAR_ENTITY_ID');
			$table->string('value')->nullable();
			$table->unique(['entity_id','attribute_id'], 'UNQ_CUSTOMER_ADDRESS_ENTITY_VARCHAR_ENTITY_ID_ATTRIBUTE_ID');
			$table->index(['entity_id','attribute_id','value'], 'IDX_CUSTOMER_ADDRESS_ENTITY_VARCHAR_ENTITY_ID_ATTRIBUTE_ID_VALUE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('customer_address_entity_varchar');
	}

}
