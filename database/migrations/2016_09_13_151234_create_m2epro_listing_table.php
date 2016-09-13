<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproListingTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_listing', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('account_id')->unsigned()->index('account_id');
			$table->integer('marketplace_id')->unsigned()->index('marketplace_id');
			$table->string('title')->index('title');
			$table->integer('store_id')->unsigned()->index('store_id');
			$table->integer('products_total_count')->unsigned()->default(0);
			$table->integer('products_active_count')->unsigned()->default(0);
			$table->integer('products_inactive_count')->unsigned()->default(0);
			$table->integer('items_active_count')->unsigned()->default(0);
			$table->boolean('source_products')->default(1);
			$table->boolean('categories_add_action')->default(0);
			$table->boolean('categories_delete_action')->default(0);
			$table->text('additional_data', 65535)->nullable();
			$table->string('component_mode', 10)->nullable()->index('component_mode');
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
		Schema::drop('m2epro_listing');
	}

}
