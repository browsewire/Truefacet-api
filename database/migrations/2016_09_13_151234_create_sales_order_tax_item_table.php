<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesOrderTaxItemTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_order_tax_item', function(Blueprint $table)
		{
			$table->increments('tax_item_id');
			$table->integer('tax_id')->unsigned()->index('IDX_SALES_ORDER_TAX_ITEM_TAX_ID');
			$table->integer('item_id')->unsigned()->index('IDX_SALES_ORDER_TAX_ITEM_ITEM_ID');
			$table->decimal('tax_percent', 12, 4);
			$table->unique(['tax_id','item_id'], 'UNQ_SALES_ORDER_TAX_ITEM_TAX_ID_ITEM_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sales_order_tax_item');
	}

}
