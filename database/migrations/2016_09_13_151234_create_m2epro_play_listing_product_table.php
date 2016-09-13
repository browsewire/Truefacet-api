<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproPlayListingProductTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_play_listing_product', function(Blueprint $table)
		{
			$table->integer('listing_product_id')->unsigned()->primary();
			$table->string('general_id', 20)->nullable()->index('general_id');
			$table->string('general_id_type')->nullable()->index('general_id_type');
			$table->boolean('is_variation_product')->default(0)->index('is_variation_product');
			$table->boolean('is_variation_matched')->default(0)->index('is_variation_matched');
			$table->integer('play_listing_id')->unsigned()->nullable()->index('play_listing_id');
			$table->string('link_info')->nullable();
			$table->boolean('general_id_search_status')->default(0)->index('general_id_search_status');
			$table->text('general_id_search_suggest_data', 65535)->nullable();
			$table->string('sku')->nullable()->index('sku');
			$table->string('dispatch_to')->nullable()->index('dispatch_to');
			$table->string('dispatch_from')->nullable()->index('dispatch_from');
			$table->decimal('online_price_gbr', 12, 4)->unsigned()->nullable()->index('online_price_gbr');
			$table->decimal('online_price_euro', 12, 4)->unsigned()->nullable()->index('online_price_euro');
			$table->decimal('online_shipping_price_gbr', 12, 4)->unsigned()->nullable()->index('online_shipping_price_gbr');
			$table->decimal('online_shipping_price_euro', 12, 4)->unsigned()->nullable()->index('online_shipping_price_euro');
			$table->integer('online_qty')->unsigned()->nullable()->index('online_qty');
			$table->string('condition')->nullable()->index('condition');
			$table->string('condition_note')->nullable();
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
		Schema::drop('m2epro_play_listing_product');
	}

}
