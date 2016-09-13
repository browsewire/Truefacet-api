<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayTemplateShippingTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_template_shipping', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('marketplace_id')->unsigned()->index('marketplace_id');
			$table->string('title')->index('title');
			$table->boolean('is_custom_template')->default(1)->index('is_custom_template');
			$table->string('country');
			$table->string('postal_code');
			$table->string('address');
			$table->integer('dispatch_time')->unsigned()->default(1);
			$table->boolean('local_shipping_rate_table_mode')->default(0);
			$table->boolean('international_shipping_rate_table_mode')->default(0);
			$table->boolean('local_shipping_mode')->default(0);
			$table->boolean('local_shipping_discount_mode')->default(0);
			$table->text('local_shipping_discount_profile_id', 65535)->nullable();
			$table->string('cash_on_delivery_cost')->nullable();
			$table->boolean('international_shipping_mode')->default(0);
			$table->boolean('international_shipping_discount_mode')->default(0);
			$table->text('international_shipping_discount_profile_id', 65535)->nullable();
			$table->text('excluded_locations', 65535)->nullable();
			$table->boolean('cross_border_trade')->default(0);
			$table->boolean('global_shipping_program')->default(0);
			$table->dateTime('update_date')->nullable();
			$table->dateTime('create_date')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_ebay_template_shipping');
	}

}
