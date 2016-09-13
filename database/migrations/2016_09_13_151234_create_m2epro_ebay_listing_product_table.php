<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayListingProductTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_listing_product', function(Blueprint $table)
		{
			$table->integer('listing_product_id')->unsigned()->primary();
			$table->integer('template_category_id')->unsigned()->nullable()->index('template_category_id');
			$table->integer('template_other_category_id')->unsigned()->nullable()->index('template_other_category_id');
			$table->integer('ebay_item_id')->unsigned()->nullable()->index('ebay_item_id');
			$table->string('online_sku')->nullable()->index('online_sku');
			$table->string('online_title')->nullable()->index('online_title');
			$table->decimal('online_start_price', 12, 4)->unsigned()->nullable()->index('online_start_price');
			$table->decimal('online_reserve_price', 12, 4)->unsigned()->nullable()->index('online_reserve_price');
			$table->decimal('online_buyitnow_price', 12, 4)->unsigned()->nullable()->index('online_buyitnow_price');
			$table->integer('online_qty')->unsigned()->nullable()->index('online_qty');
			$table->integer('online_qty_sold')->unsigned()->nullable()->index('online_qty_sold');
			$table->integer('online_bids')->unsigned()->nullable()->index('online_bids');
			$table->string('online_category')->nullable()->index('online_category');
			$table->dateTime('start_date')->nullable()->index('start_date');
			$table->dateTime('end_date')->nullable()->index('end_date');
			$table->boolean('template_payment_mode')->default(0)->index('template_payment_mode');
			$table->integer('template_payment_id')->unsigned()->nullable()->index('template_payment_id');
			$table->integer('template_payment_custom_id')->unsigned()->nullable()->index('template_payment_custom_id');
			$table->integer('template_payment_policy_id')->unsigned()->nullable()->index('template_payment_policy_id');
			$table->boolean('template_shipping_mode')->default(0)->index('template_shipping_mode');
			$table->integer('template_shipping_id')->unsigned()->nullable()->index('template_shipping_id');
			$table->integer('template_shipping_custom_id')->unsigned()->nullable()->index('template_shipping_custom_id');
			$table->integer('template_shipping_policy_id')->unsigned()->nullable()->index('template_shipping_policy_id');
			$table->boolean('template_return_mode')->default(0)->index('template_return_mode');
			$table->integer('template_return_id')->unsigned()->nullable()->index('template_return_id');
			$table->integer('template_return_custom_id')->unsigned()->nullable()->index('template_return_custom_id');
			$table->integer('template_return_policy_id')->unsigned()->nullable()->index('template_return_policy_id');
			$table->boolean('template_description_mode')->default(0)->index('template_description_mode');
			$table->integer('template_description_id')->unsigned()->nullable()->index('template_description_id');
			$table->integer('template_description_custom_id')->unsigned()->nullable()->index('template_description_custom_id');
			$table->boolean('template_selling_format_mode')->default(0)->index('template_selling_format_mode');
			$table->integer('template_selling_format_id')->unsigned()->nullable()->index('template_selling_format_id');
			$table->integer('template_selling_format_custom_id')->unsigned()->nullable()->index('template_selling_format_custom_id');
			$table->boolean('template_synchronization_mode')->default(0)->index('template_synchronization_mode');
			$table->integer('template_synchronization_id')->unsigned()->nullable()->index('template_synchronization_id');
			$table->integer('template_synchronization_custom_id')->unsigned()->nullable()->index('template_synchronization_custom_id');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_ebay_listing_product');
	}

}
