<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCustomerpartnerEntityAdditionalinfoTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('customerpartner_entity_additionalinfo', function(Blueprint $table)
		{
			$table->integer('userid');
			$table->text('address', 65535);
			$table->text('postalcode', 65535);
			$table->text('city', 65535);
			$table->text('area', 65535);
			$table->text('addurl', 65535);
			$table->integer('price');
			$table->text('additional', 65535);
			$table->text('mobile', 65535);
			$table->integer('addinfoid', true);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('customerpartner_entity_additionalinfo');
	}

}
