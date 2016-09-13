<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateWishlistItemOptionTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('wishlist_item_option', function(Blueprint $table)
		{
			$table->increments('option_id');
			$table->integer('wishlist_item_id')->unsigned()->index('FK_A014B30B04B72DD0EAB3EECD779728D6');
			$table->integer('product_id')->unsigned();
			$table->string('code');
			$table->text('value', 65535)->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('wishlist_item_option');
	}

}
