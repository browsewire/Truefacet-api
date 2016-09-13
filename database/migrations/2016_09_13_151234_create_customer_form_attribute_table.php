<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCustomerFormAttributeTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('customer_form_attribute', function(Blueprint $table)
		{
			$table->string('form_code', 32);
			$table->smallInteger('attribute_id')->unsigned()->index('IDX_CUSTOMER_FORM_ATTRIBUTE_ATTRIBUTE_ID');
			$table->primary(['form_code','attribute_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('customer_form_attribute');
	}

}
