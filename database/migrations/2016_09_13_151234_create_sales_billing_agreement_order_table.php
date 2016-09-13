<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesBillingAgreementOrderTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_billing_agreement_order', function(Blueprint $table)
		{
			$table->integer('agreement_id')->unsigned();
			$table->integer('order_id')->unsigned()->index('IDX_SALES_BILLING_AGREEMENT_ORDER_ORDER_ID');
			$table->primary(['agreement_id','order_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sales_billing_agreement_order');
	}

}
