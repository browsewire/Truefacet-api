<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproPlayListingTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_play_listing', function(Blueprint $table)
		{
			$table->integer('listing_id')->unsigned()->primary();
			$table->integer('template_selling_format_id')->unsigned()->index('template_selling_format_id');
			$table->integer('template_synchronization_id')->unsigned()->index('template_synchronization_id');
			$table->boolean('sku_mode')->default(0);
			$table->string('sku_custom_attribute');
			$table->boolean('generate_sku_mode')->default(0)->index('generate_sku_mode');
			$table->string('general_id_mode');
			$table->string('general_id_custom_attribute');
			$table->boolean('search_by_magento_title_mode')->default(1);
			$table->boolean('dispatch_to_mode')->default(0);
			$table->string('dispatch_to_value');
			$table->string('dispatch_to_custom_attribute');
			$table->boolean('dispatch_from_mode')->default(0);
			$table->string('dispatch_from_value');
			$table->boolean('shipping_price_gbr_mode')->default(0);
			$table->decimal('shipping_price_gbr_value', 12)->unsigned();
			$table->string('shipping_price_gbr_custom_attribute');
			$table->boolean('shipping_price_euro_mode')->default(0);
			$table->decimal('shipping_price_euro_value', 12)->unsigned();
			$table->string('shipping_price_euro_custom_attribute');
			$table->boolean('condition_mode')->default(0);
			$table->string('condition_value');
			$table->string('condition_custom_attribute');
			$table->boolean('condition_note_mode')->default(0);
			$table->text('condition_note_value', 65535);
			$table->string('condition_note_custom_attribute');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_play_listing');
	}

}
