<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesBillingAgreementTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_billing_agreement', function(Blueprint $table)
		{
			$table->increments('agreement_id');
			$table->integer('customer_id')->unsigned()->index('IDX_SALES_BILLING_AGREEMENT_CUSTOMER_ID');
			$table->string('method_code', 32);
			$table->string('reference_id', 32);
			$table->string('status', 20);
			$table->timestamps();
			$table->smallInteger('store_id')->unsigned()->nullable()->index('IDX_SALES_BILLING_AGREEMENT_STORE_ID');
			$table->string('agreement_label')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sales_billing_agreement');
	}

}
