<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproBuyAccountTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_buy_account', function(Blueprint $table)
		{
			$table->integer('account_id')->unsigned()->primary();
			$table->string('server_hash');
			$table->string('web_login');
			$table->string('ftp_login');
			$table->boolean('ftp_new_sku_access')->default(0);
			$table->boolean('ftp_inventory_access')->default(0);
			$table->boolean('ftp_orders_access')->default(0);
			$table->integer('related_store_id')->unsigned()->default(0);
			$table->boolean('other_listings_synchronization')->default(1);
			$table->dateTime('other_listings_first_synchronization')->nullable();
			$table->boolean('other_listings_mapping_mode')->default(0);
			$table->string('other_listings_mapping_settings')->nullable();
			$table->boolean('other_listings_move_mode')->default(0);
			$table->string('other_listings_move_settings')->nullable();
			$table->string('other_listings_update_titles_settings')->nullable();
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
		Schema::drop('m2epro_buy_account');
	}

}
