<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproListingOtherTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_listing_other', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('account_id')->unsigned()->index('account_id');
			$table->integer('marketplace_id')->unsigned()->index('marketplace_id');
			$table->integer('product_id')->unsigned()->nullable()->index('product_id');
			$table->boolean('status')->default(0)->index('status');
			$table->boolean('status_changer')->default(0)->index('status_changer');
			$table->string('component_mode', 10)->nullable()->index('component_mode');
			$table->text('additional_data', 65535)->nullable();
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
		Schema::drop('m2epro_listing_other');
	}

}
