<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproAmazonOrderItemTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_amazon_order_item', function(Blueprint $table)
		{
			$table->integer('order_item_id')->unsigned()->primary();
			$table->string('amazon_order_item_id');
			$table->string('title')->index('title');
			$table->string('sku')->nullable()->index('sku');
			$table->string('general_id')->nullable()->index('general_id');
			$table->boolean('is_isbn_general_id')->default(0);
			$table->decimal('price', 12, 4)->unsigned();
			$table->decimal('gift_price', 12, 4)->unsigned()->default(0.0000);
			$table->string('gift_message', 500)->nullable();
			$table->string('gift_type')->nullable();
			$table->text('tax_details', 65535)->nullable();
			$table->text('discount_details', 65535)->nullable();
			$table->string('currency', 10);
			$table->integer('qty_purchased')->unsigned()->default(0);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_amazon_order_item');
	}

}
