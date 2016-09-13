<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateUnbxdProductSyncTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('unbxd_product_sync', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('product_id')->unsigned();
			$table->smallInteger('website_id')->unsigned();
			$table->boolean('synced')->default(0);
			$table->dateTime('updated_time')->nullable();
			$table->dateTime('sync_time')->nullable();
			$table->enum('operation', array('ADD','DELETE'))->default('ADD');
			$table->unique(['product_id','website_id'], 'product_id');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('unbxd_product_sync');
	}

}
