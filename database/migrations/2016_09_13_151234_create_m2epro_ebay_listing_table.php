<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayListingTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_listing', function(Blueprint $table)
		{
			$table->integer('listing_id')->unsigned()->primary();
			$table->integer('products_sold_count')->unsigned()->default(0)->index('products_sold_count');
			$table->integer('items_sold_count')->unsigned()->default(0)->index('items_sold_count');
			$table->boolean('auto_mode')->default(0)->index('auto_mode');
			$table->boolean('auto_global_adding_mode')->default(0)->index('auto_global_adding_mode');
			$table->integer('auto_global_adding_template_category_id')->unsigned()->nullable()->index('auto_global_adding_template_category_id');
			$table->integer('auto_global_adding_template_other_category_id')->unsigned()->nullable()->index('auto_global_adding_template_other_category_id');
			$table->boolean('auto_website_adding_mode')->default(0)->index('auto_website_adding_mode');
			$table->integer('auto_website_adding_template_category_id')->unsigned()->nullable()->index('auto_website_adding_template_category_id');
			$table->integer('auto_website_adding_template_other_category_id')->unsigned()->nullable()->index('auto_website_adding_template_other_category_id');
			$table->boolean('auto_website_deleting_mode')->default(0)->index('auto_website_deleting_mode');
			$table->boolean('template_payment_mode')->default(1)->index('template_payment_mode');
			$table->integer('template_payment_id')->unsigned()->nullable()->index('template_payment_id');
			$table->integer('template_payment_custom_id')->unsigned()->nullable()->index('template_payment_custom_id');
			$table->integer('template_payment_policy_id')->unsigned()->nullable()->index('template_payment_policy_id');
			$table->boolean('template_shipping_mode')->default(1)->index('template_shipping_mode');
			$table->integer('template_shipping_id')->unsigned()->nullable()->index('template_shipping_id');
			$table->integer('template_shipping_custom_id')->unsigned()->nullable()->index('template_shipping_custom_id');
			$table->integer('template_shipping_policy_id')->unsigned()->nullable()->index('template_shipping_policy_id');
			$table->boolean('template_return_mode')->default(1)->index('template_return_mode');
			$table->integer('template_return_id')->unsigned()->nullable()->index('template_return_id');
			$table->integer('template_return_custom_id')->unsigned()->nullable()->index('template_return_custom_id');
			$table->integer('template_return_policy_id')->unsigned()->nullable()->index('template_return_policy_id');
			$table->boolean('template_description_mode')->default(1)->index('template_description_mode');
			$table->integer('template_description_id')->unsigned()->nullable()->index('template_description_id');
			$table->integer('template_description_custom_id')->unsigned()->nullable()->index('template_description_custom_id');
			$table->boolean('template_selling_format_mode')->default(1)->index('template_selling_format_mode');
			$table->integer('template_selling_format_id')->unsigned()->nullable()->index('template_selling_format_id');
			$table->integer('template_selling_format_custom_id')->unsigned()->nullable()->index('template_selling_format_custom_id');
			$table->boolean('template_synchronization_mode')->default(1)->index('template_synchronization_mode');
			$table->integer('template_synchronization_id')->unsigned()->nullable()->index('template_synchronization_id');
			$table->integer('template_synchronization_custom_id')->unsigned()->nullable()->index('template_synchronization_custom_id');
			$table->text('product_add_ids', 65535)->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_ebay_listing');
	}

}
