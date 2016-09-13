<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateWishlistTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('wishlist', function(Blueprint $table)
		{
			$table->increments('wishlist_id');
			$table->integer('customer_id')->unsigned()->default(0)->unique('UNQ_WISHLIST_CUSTOMER_ID');
			$table->smallInteger('shared')->unsigned()->default(0)->index('IDX_WISHLIST_SHARED');
			$table->string('sharing_code', 32)->nullable();
			$table->dateTime('updated_at')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('wishlist');
	}

}
