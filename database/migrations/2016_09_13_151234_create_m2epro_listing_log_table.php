<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproListingLogTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_listing_log', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('listing_id')->unsigned()->nullable()->index('listing_id');
			$table->integer('product_id')->unsigned()->nullable()->index('product_id');
			$table->integer('listing_product_id')->unsigned()->nullable()->index('listing_product_id');
			$table->string('listing_title')->nullable()->index('listing_title');
			$table->string('product_title')->nullable()->index('product_title');
			$table->integer('action_id')->unsigned()->nullable()->index('action_id');
			$table->boolean('action')->default(1)->index('action');
			$table->boolean('initiator')->default(0)->index('initiator');
			$table->string('creator')->nullable()->index('creator');
			$table->boolean('type')->default(1)->index('type');
			$table->boolean('priority')->default(3)->index('priority');
			$table->text('description', 65535)->nullable();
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
		Schema::drop('m2epro_listing_log');
	}

}
