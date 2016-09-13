<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesruleCustomerTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('salesrule_customer', function(Blueprint $table)
		{
			$table->increments('rule_customer_id');
			$table->integer('rule_id')->unsigned()->default(0);
			$table->integer('customer_id')->unsigned()->default(0);
			$table->smallInteger('times_used')->unsigned()->default(0);
			$table->index(['rule_id','customer_id'], 'IDX_SALESRULE_CUSTOMER_RULE_ID_CUSTOMER_ID');
			$table->index(['customer_id','rule_id'], 'IDX_SALESRULE_CUSTOMER_CUSTOMER_ID_RULE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('salesrule_customer');
	}

}
