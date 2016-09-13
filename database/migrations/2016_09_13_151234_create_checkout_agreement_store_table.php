<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCheckoutAgreementStoreTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('checkout_agreement_store', function(Blueprint $table)
		{
			$table->integer('agreement_id')->unsigned();
			$table->smallInteger('store_id')->unsigned()->index('FK_CHECKOUT_AGREEMENT_STORE_STORE_ID_CORE_STORE_STORE_ID');
			$table->primary(['agreement_id','store_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('checkout_agreement_store');
	}

}
