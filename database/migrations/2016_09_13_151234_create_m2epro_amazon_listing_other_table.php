<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproAmazonListingOtherTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_amazon_listing_other', function(Blueprint $table)
		{
			$table->integer('listing_other_id')->unsigned()->primary();
			$table->string('general_id')->index('general_id');
			$table->string('sku')->index('sku');
			$table->string('title')->index('title');
			$table->decimal('online_price', 12, 4)->unsigned()->default(0.0000)->index('online_price');
			$table->integer('online_qty')->unsigned()->default(0)->index('online_qty');
			$table->boolean('is_afn_channel')->default(0)->index('is_afn_channel');
			$table->boolean('is_isbn_general_id')->default(0)->index('is_isbn_general_id');
			$table->dateTime('start_date')->index('start_date');
			$table->dateTime('end_date')->nullable()->index('end_date');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_amazon_listing_other');
	}

}
