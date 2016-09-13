<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCustomerpartnerEntitySaleperpartnerTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('customerpartner_entity_saleperpartner', function(Blueprint $table)
		{
			$table->integer('autoid', true);
			$table->integer('mageuserid');
			$table->integer('totalsale');
			$table->integer('amountrecived');
			$table->integer('amountpaid');
			$table->integer('amountremain');
			$table->decimal('commision', 10, 0);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('customerpartner_entity_saleperpartner');
	}

}
