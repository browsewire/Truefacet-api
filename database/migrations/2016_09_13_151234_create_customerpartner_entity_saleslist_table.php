<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCustomerpartnerEntitySaleslistTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('customerpartner_entity_saleslist', function(Blueprint $table)
		{
			$table->integer('autoid', true);
			$table->string('mageproid');
			$table->string('mageorderid');
			$table->string('magerealorderid');
			$table->string('magequantity');
			$table->string('mageproownerid');
			$table->integer('cpprostatus');
			$table->string('magebuyerid');
			$table->string('mageproprice');
			$table->string('mageproname');
			$table->string('totalamount');
			$table->string('totalcommision');
			$table->string('actualparterprocost');
			$table->dateTime('cleared_at');
			$table->integer('notifycomment')->nullable()->default(0);
			$table->integer('sellerpayout')->nullable()->default(0);
			$table->string('sellerpayouttype')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('customerpartner_entity_saleslist');
	}

}
