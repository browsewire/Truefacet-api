<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproAmazonAccountTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_amazon_account', function(Blueprint $table)
		{
			$table->integer('account_id')->unsigned()->primary();
			$table->string('server_hash');
			$table->integer('marketplace_id')->unsigned();
			$table->string('merchant_id');
			$table->integer('related_store_id')->default(0);
			$table->boolean('other_listings_synchronization')->default(1);
			$table->boolean('other_listings_mapping_mode')->default(0);
			$table->string('other_listings_mapping_settings')->nullable();
			$table->boolean('other_listings_move_mode')->default(0);
			$table->string('other_listings_move_settings')->nullable();
			$table->boolean('orders_mode')->default(1);
			$table->dateTime('orders_last_synchronization')->nullable();
			$table->text('magento_orders_settings', 65535);
			$table->text('info', 65535)->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_amazon_account');
	}

}
