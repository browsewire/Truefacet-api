<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateDownloadableLinkPurchasedItemTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('downloadable_link_purchased_item', function(Blueprint $table)
		{
			$table->increments('item_id');
			$table->integer('purchased_id')->unsigned()->default(0)->index('IDX_DOWNLOADABLE_LINK_PURCHASED_ITEM_PURCHASED_ID');
			$table->integer('order_item_id')->unsigned()->nullable()->default(0)->index('IDX_DOWNLOADABLE_LINK_PURCHASED_ITEM_ORDER_ITEM_ID');
			$table->integer('product_id')->unsigned()->nullable()->default(0);
			$table->string('link_hash')->nullable()->index('IDX_DOWNLOADABLE_LINK_PURCHASED_ITEM_LINK_HASH');
			$table->integer('number_of_downloads_bought')->unsigned()->default(0);
			$table->integer('number_of_downloads_used')->unsigned()->default(0);
			$table->integer('link_id')->unsigned()->default(0);
			$table->string('link_title')->nullable();
			$table->smallInteger('is_shareable')->unsigned()->default(0);
			$table->string('link_url')->nullable();
			$table->string('link_file')->nullable();
			$table->string('link_type')->nullable();
			$table->string('status', 50)->nullable();
			$table->timestamps();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('downloadable_link_purchased_item');
	}

}
