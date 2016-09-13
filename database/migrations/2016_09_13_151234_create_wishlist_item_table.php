<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateWishlistItemTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('wishlist_item', function(Blueprint $table)
		{
			$table->increments('wishlist_item_id');
			$table->integer('wishlist_id')->unsigned()->default(0)->index('IDX_WISHLIST_ITEM_WISHLIST_ID');
			$table->integer('product_id')->unsigned()->default(0)->index('IDX_WISHLIST_ITEM_PRODUCT_ID');
			$table->smallInteger('store_id')->unsigned()->nullable()->index('IDX_WISHLIST_ITEM_STORE_ID');
			$table->dateTime('added_at')->nullable();
			$table->text('description', 65535)->nullable();
			$table->decimal('qty', 12, 4);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('wishlist_item');
	}

}
