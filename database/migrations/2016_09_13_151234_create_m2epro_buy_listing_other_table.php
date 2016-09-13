<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproBuyListingOtherTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_buy_listing_other', function(Blueprint $table)
		{
			$table->integer('listing_other_id')->unsigned()->primary();
			$table->integer('general_id')->unsigned()->index('general_id');
			$table->string('sku')->index('sku');
			$table->string('title')->nullable()->index('title');
			$table->decimal('online_price', 12, 4)->unsigned()->default(0.0000)->index('online_price');
			$table->integer('online_qty')->unsigned()->default(0)->index('online_qty');
			$table->boolean('condition')->index('condition');
			$table->string('condition_note');
			$table->decimal('shipping_standard_rate', 12, 4)->unsigned()->index('shipping_standard_rate');
			$table->boolean('shipping_expedited_mode')->index('shipping_expedited_mode');
			$table->decimal('shipping_expedited_rate', 12, 4)->unsigned()->index('shipping_expedited_rate');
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
		Schema::drop('m2epro_buy_listing_other');
	}

}
