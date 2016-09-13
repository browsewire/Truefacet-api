<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproAmazonListingTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_amazon_listing', function(Blueprint $table)
		{
			$table->integer('listing_id')->unsigned()->primary();
			$table->integer('template_selling_format_id')->unsigned()->index('template_selling_format_id');
			$table->integer('template_synchronization_id')->unsigned()->index('template_synchronization_id');
			$table->boolean('sku_mode')->default(0);
			$table->string('sku_custom_attribute');
			$table->boolean('generate_sku_mode')->default(0)->index('generate_sku_mode');
			$table->boolean('general_id_mode')->default(0);
			$table->string('general_id_custom_attribute');
			$table->boolean('worldwide_id_mode')->default(0);
			$table->string('worldwide_id_custom_attribute');
			$table->boolean('search_by_magento_title_mode')->default(1);
			$table->boolean('condition_mode')->default(0);
			$table->string('condition_value');
			$table->string('condition_custom_attribute');
			$table->boolean('condition_note_mode')->default(0);
			$table->string('condition_note_value', 2000);
			$table->string('condition_note_custom_attribute');
			$table->boolean('handling_time_mode')->default(0);
			$table->integer('handling_time_value')->unsigned()->default(1);
			$table->string('handling_time_custom_attribute');
			$table->boolean('restock_date_mode')->default(1);
			$table->dateTime('restock_date_value');
			$table->string('restock_date_custom_attribute');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_amazon_listing');
	}

}
