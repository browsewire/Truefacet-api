<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproAmazonListingProductTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_amazon_listing_product', function(Blueprint $table)
		{
			$table->integer('listing_product_id')->unsigned()->primary();
			$table->integer('template_new_product_id')->unsigned()->nullable()->index('template_new_product_id');
			$table->boolean('is_variation_product')->default(0)->index('is_variation_product');
			$table->boolean('is_variation_matched')->default(0)->index('is_variation_matched');
			$table->string('general_id')->nullable()->index('general_id');
			$table->boolean('general_id_search_status')->default(0)->index('general_id_search_status');
			$table->text('general_id_search_suggest_data', 65535)->nullable();
			$table->string('worldwide_id')->nullable()->index('worldwide_id');
			$table->string('sku')->nullable()->index('sku');
			$table->decimal('online_price', 12, 4)->unsigned()->nullable()->index('online_price');
			$table->decimal('online_sale_price', 12, 4)->unsigned()->nullable()->index('online_sale_price');
			$table->dateTime('online_sale_price_start_date')->nullable();
			$table->dateTime('online_sale_price_end_date')->nullable();
			$table->integer('online_qty')->unsigned()->nullable()->index('online_qty');
			$table->boolean('is_afn_channel')->nullable()->index('is_afn_channel');
			$table->boolean('is_isbn_general_id')->nullable()->index('is_isbn_general_id');
			$table->boolean('is_upc_worldwide_id')->nullable()->index('is_upc_worldwide_id');
			$table->boolean('ignore_next_inventory_synch')->default(0)->index('ignore_next_inventory_synch');
			$table->dateTime('start_date')->nullable()->index('start_date');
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
		Schema::drop('m2epro_amazon_listing_product');
	}

}
