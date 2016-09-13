<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateTaxOrderAggregatedCreatedTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('tax_order_aggregated_created', function(Blueprint $table)
		{
			$table->increments('id');
			$table->date('period')->nullable();
			$table->smallInteger('store_id')->unsigned()->nullable()->index('IDX_TAX_ORDER_AGGREGATED_CREATED_STORE_ID');
			$table->string('code');
			$table->string('order_status', 50);
			$table->float('percent', 10, 0)->nullable();
			$table->integer('orders_count')->unsigned()->default(0);
			$table->float('tax_base_amount_sum', 10, 0)->nullable();
			$table->unique(['period','store_id','code','percent','order_status'], 'FCA5E2C02689EB2641B30580D7AACF12');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('tax_order_aggregated_created');
	}

}
