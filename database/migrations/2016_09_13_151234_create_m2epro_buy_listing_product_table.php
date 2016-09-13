<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproBuyListingProductTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_buy_listing_product', function(Blueprint $table)
		{
			$table->integer('listing_product_id')->unsigned()->primary();
			$table->integer('template_new_product_id')->unsigned()->nullable()->index('template_new_product_id');
			$table->boolean('is_variation_product')->default(0)->index('is_variation_product');
			$table->boolean('is_variation_matched')->default(0)->index('is_variation_matched');
			$table->integer('general_id')->unsigned()->nullable()->index('general_id');
			$table->boolean('general_id_search_status')->default(0)->index('general_id_search_status');
			$table->text('general_id_search_suggest_data', 65535)->nullable();
			$table->string('sku')->nullable()->index('sku');
			$table->decimal('online_price', 12, 4)->unsigned()->nullable()->index('online_price');
			$table->integer('online_qty')->unsigned()->nullable()->index('online_qty');
			$table->boolean('condition')->nullable()->index('condition');
			$table->string('condition_note')->nullable();
			$table->decimal('shipping_standard_rate', 12, 4)->unsigned()->nullable()->index('shipping_standard_rate');
			$table->boolean('shipping_expedited_mode')->nullable()->index('shipping_expedited_mode');
			$table->decimal('shipping_expedited_rate', 12, 4)->unsigned()->nullable()->index('shipping_expedited_rate');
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
		Schema::drop('m2epro_buy_listing_product');
	}

}
