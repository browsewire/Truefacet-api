<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayListingOtherTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_listing_other', function(Blueprint $table)
		{
			$table->integer('listing_other_id')->unsigned()->primary();
			$table->decimal('item_id', 20, 0)->unsigned()->index('item_id');
			$table->string('sku')->nullable()->index('sku');
			$table->string('title')->index('title');
			$table->text('old_items', 65535)->nullable();
			$table->string('currency')->nullable()->index('currency');
			$table->decimal('online_price', 12, 4)->unsigned()->default(0.0000)->index('online_price');
			$table->integer('online_qty')->unsigned()->default(0)->index('online_qty');
			$table->integer('online_qty_sold')->unsigned()->default(0)->index('online_qty_sold');
			$table->integer('online_bids')->unsigned()->nullable()->index('online_bids');
			$table->dateTime('start_date')->index('start_date');
			$table->dateTime('end_date')->nullable()->index('end_date');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_ebay_listing_other');
	}

}
