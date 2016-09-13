<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproPlayOrderItemTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_play_order_item', function(Blueprint $table)
		{
			$table->integer('order_item_id')->unsigned()->primary();
			$table->integer('play_order_item_id')->unsigned();
			$table->integer('listing_id')->unsigned()->index('listing_id');
			$table->string('sku')->nullable()->index('sku');
			$table->string('title')->nullable()->index('title');
			$table->decimal('price', 12, 4)->unsigned()->default(0.0000);
			$table->integer('qty')->unsigned()->default(0);
			$table->string('currency', 10);
			$table->decimal('fee', 12, 4)->unsigned()->default(0.0000);
			$table->decimal('exchange_rate', 12, 4)->unsigned()->default(0.0000);
			$table->decimal('proceed', 12, 4)->unsigned()->default(0.0000);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_play_order_item');
	}

}
