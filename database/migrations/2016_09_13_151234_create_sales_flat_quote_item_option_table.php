<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesFlatQuoteItemOptionTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_flat_quote_item_option', function(Blueprint $table)
		{
			$table->increments('option_id');
			$table->integer('item_id')->unsigned()->index('IDX_SALES_FLAT_QUOTE_ITEM_OPTION_ITEM_ID');
			$table->integer('product_id')->unsigned();
			$table->string('code');
			$table->text('value', 65535)->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sales_flat_quote_item_option');
	}

}
