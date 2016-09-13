<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateDownloadableLinkPurchasedTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('downloadable_link_purchased', function(Blueprint $table)
		{
			$table->increments('purchased_id');
			$table->integer('order_id')->unsigned()->nullable()->default(0)->index('IDX_DOWNLOADABLE_LINK_PURCHASED_ORDER_ID');
			$table->string('order_increment_id', 50)->nullable();
			$table->integer('order_item_id')->unsigned()->default(0)->index('IDX_DOWNLOADABLE_LINK_PURCHASED_ORDER_ITEM_ID');
			$table->timestamps();
			$table->integer('customer_id')->unsigned()->nullable()->default(0)->index('IDX_DOWNLOADABLE_LINK_PURCHASED_CUSTOMER_ID');
			$table->string('product_name')->nullable();
			$table->string('product_sku')->nullable();
			$table->string('link_section_title')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('downloadable_link_purchased');
	}

}
