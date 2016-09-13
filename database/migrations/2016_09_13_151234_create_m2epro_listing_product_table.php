<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproListingProductTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_listing_product', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('listing_id')->unsigned()->index('listing_id');
			$table->integer('product_id')->unsigned()->index('product_id');
			$table->boolean('status')->default(0)->index('status');
			$table->boolean('status_changer')->default(0)->index('status_changer');
			$table->string('component_mode', 10)->nullable()->index('component_mode');
			$table->text('additional_data', 65535)->nullable();
			$table->boolean('tried_to_list')->default(0)->index('tried_to_list');
			$table->boolean('synch_status')->default(0)->index('synch_status');
			$table->text('synch_reasons', 65535)->nullable();
			$table->dateTime('create_date')->nullable();
			$table->dateTime('update_date')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_listing_product');
	}

}
