<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproPlayListingOtherTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_play_listing_other', function(Blueprint $table)
		{
			$table->integer('listing_other_id')->unsigned()->primary();
			$table->string('general_id', 20)->index('general_id');
			$table->string('general_id_type')->index('general_id_type');
			$table->integer('play_listing_id')->unsigned()->index('play_listing_id');
			$table->string('link_info')->nullable();
			$table->string('sku')->index('sku');
			$table->string('title')->index('title');
			$table->string('dispatch_to')->index('dispatch_to');
			$table->string('dispatch_from')->index('dispatch_from');
			$table->decimal('online_price_gbr', 12, 4)->unsigned()->default(0.0000)->index('online_price_gbr');
			$table->decimal('online_price_euro', 12, 4)->unsigned()->default(0.0000)->index('online_price_euro');
			$table->integer('online_qty')->unsigned()->default(0)->index('online_qty');
			$table->string('condition')->index('condition');
			$table->text('condition_note', 65535);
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
		Schema::drop('m2epro_play_listing_other');
	}

}
