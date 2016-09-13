<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCustomerAddressEntityTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('customer_address_entity', function(Blueprint $table)
		{
			$table->increments('entity_id');
			$table->smallInteger('entity_type_id')->unsigned()->default(0);
			$table->smallInteger('attribute_set_id')->unsigned()->default(0);
			$table->string('increment_id', 50)->nullable();
			$table->integer('parent_id')->unsigned()->nullable()->index('IDX_CUSTOMER_ADDRESS_ENTITY_PARENT_ID');
			$table->timestamps();
			$table->smallInteger('is_active')->unsigned()->default(1);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('customer_address_entity');
	}

}
