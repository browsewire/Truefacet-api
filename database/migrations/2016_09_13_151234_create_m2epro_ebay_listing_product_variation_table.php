<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayListingProductVariationTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_listing_product_variation', function(Blueprint $table)
		{
			$table->integer('listing_product_variation_id')->unsigned()->primary();
			$table->boolean('add')->default(0)->index('add');
			$table->boolean('delete')->default(0)->index('delete');
			$table->decimal('online_price', 12, 4)->unsigned()->nullable()->index('online_price');
			$table->integer('online_qty')->unsigned()->nullable()->index('online_qty');
			$table->integer('online_qty_sold')->unsigned()->nullable()->index('online_qty_sold');
			$table->boolean('status')->default(0)->index('status');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_ebay_listing_product_variation');
	}

}
