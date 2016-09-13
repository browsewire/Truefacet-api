<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayAccountTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_account', function(Blueprint $table)
		{
			$table->integer('account_id')->unsigned()->primary();
			$table->boolean('mode');
			$table->string('server_hash');
			$table->string('token_session');
			$table->dateTime('token_expired_date');
			$table->text('marketplaces_data', 65535)->nullable();
			$table->boolean('other_listings_synchronization')->default(1);
			$table->boolean('other_listings_mapping_mode')->default(0);
			$table->string('other_listings_mapping_settings')->nullable();
			$table->boolean('other_listings_synchronization_mapped_items_mode')->default(1);
			$table->dateTime('other_listings_last_synchronization')->nullable();
			$table->boolean('feedbacks_receive')->default(0);
			$table->boolean('feedbacks_auto_response')->default(0);
			$table->boolean('feedbacks_auto_response_only_positive')->default(0);
			$table->integer('feedbacks_last_used_id')->unsigned()->default(0);
			$table->string('ebay_store_title');
			$table->text('ebay_store_url', 65535);
			$table->string('ebay_store_subscription_level');
			$table->text('ebay_store_description', 65535);
			$table->text('ebay_info', 65535)->nullable();
			$table->text('ebay_shipping_discount_profiles', 65535)->nullable();
			$table->boolean('orders_mode')->default(1);
			$table->dateTime('orders_last_synchronization')->nullable();
			$table->text('magento_orders_settings', 65535);
			$table->boolean('messages_receive')->default(0);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_ebay_account');
	}

}
