<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCustomerpartnerEntityDataTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('customerpartner_entity_data', function(Blueprint $table)
		{
			$table->integer('id', true);
			$table->string('producttype', 50);
			$table->string('producttypecustom', 50);
			$table->integer('productid');
			$table->integer('mageproductid');
			$table->integer('userid');
			$table->integer('wstoreids');
			$table->string('sku');
			$table->string('customerpartnerproductid');
			$table->string('category');
			$table->string('shippingtype');
			$table->string('shippingamount');
			$table->integer('status');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('customerpartner_entity_data');
	}

}
