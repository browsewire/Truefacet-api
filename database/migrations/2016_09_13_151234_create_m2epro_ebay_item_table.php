<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayItemTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_item', function(Blueprint $table)
		{
			$table->increments('id');
			$table->decimal('item_id', 20, 0)->unsigned()->index('item_id');
			$table->integer('account_id')->unsigned()->index('account_id');
			$table->integer('marketplace_id')->unsigned()->index('marketplace_id');
			$table->integer('product_id')->unsigned()->index('product_id');
			$table->integer('store_id')->unsigned()->index('store_id');
			$table->dateTime('update_date')->nullable();
			$table->dateTime('create_date')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_ebay_item');
	}

}
