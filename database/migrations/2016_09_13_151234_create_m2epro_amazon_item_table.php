<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproAmazonItemTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_amazon_item', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('account_id')->unsigned()->index('account_id');
			$table->integer('marketplace_id')->unsigned()->index('marketplace_id');
			$table->string('sku')->index('sku');
			$table->integer('product_id')->unsigned()->index('product_id');
			$table->integer('store_id')->unsigned()->index('store_id');
			$table->text('variation_options', 65535)->nullable();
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
		Schema::drop('m2epro_amazon_item');
	}

}
