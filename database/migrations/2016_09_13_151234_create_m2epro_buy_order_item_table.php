<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproBuyOrderItemTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_buy_order_item', function(Blueprint $table)
		{
			$table->integer('order_item_id')->unsigned()->primary();
			$table->integer('buy_order_item_id')->unsigned()->index('buy_order_item_id');
			$table->string('sku')->nullable()->index('sku');
			$table->integer('general_id')->unsigned()->index('general_id');
			$table->string('title')->nullable()->index('title');
			$table->decimal('price', 12, 4)->unsigned()->default(0.0000);
			$table->decimal('tax_amount', 12, 4)->unsigned()->default(0.0000);
			$table->integer('qty')->unsigned()->default(0);
			$table->integer('qty_shipped')->unsigned()->default(0);
			$table->integer('qty_cancelled')->unsigned()->default(0);
			$table->string('currency', 10);
			$table->decimal('product_owed', 12, 4)->unsigned()->default(0.0000);
			$table->decimal('shipping_owed', 12, 4)->unsigned()->default(0.0000);
			$table->decimal('commission', 12, 4)->unsigned()->default(0.0000);
			$table->decimal('shipping_fee', 12, 4)->unsigned()->default(0.0000);
			$table->decimal('per_item_fee', 12, 4)->unsigned()->default(0.0000);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_buy_order_item');
	}

}
