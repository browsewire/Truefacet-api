<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateRwGfeedShippingTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('rw_gfeed_shipping', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('product_id')->unsigned();
			$table->smallInteger('store_id')->unsigned();
			$table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP'))->index('IDX_UPDATED_AT');
			$table->text('value', 65535);
			$table->index(['product_id','store_id'], 'IDX_PRODUCT_ID_STORE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('rw_gfeed_shipping');
	}

}
