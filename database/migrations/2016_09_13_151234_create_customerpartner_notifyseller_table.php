<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCustomerpartnerNotifysellerTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('customerpartner_notifyseller', function(Blueprint $table)
		{
			$table->integer('id', true);
			$table->integer('order_id')->nullable();
			$table->integer('product_id')->nullable();
			$table->integer('seller_id')->nullable();
			$table->string('tracking_no')->nullable();
			$table->string('shipping_label_img')->nullable();
			$table->string('carrier_name')->nullable();
			$table->string('printlabel_url')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('customerpartner_notifyseller');
	}

}
