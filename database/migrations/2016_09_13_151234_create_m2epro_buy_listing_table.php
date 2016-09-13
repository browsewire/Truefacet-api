<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproBuyListingTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_buy_listing', function(Blueprint $table)
		{
			$table->integer('listing_id')->unsigned()->primary();
			$table->integer('template_selling_format_id')->unsigned()->index('template_selling_format_id');
			$table->integer('template_synchronization_id')->unsigned()->index('template_synchronization_id');
			$table->string('sku_custom_attribute');
			$table->boolean('generate_sku_mode')->default(0)->index('generate_sku_mode');
			$table->boolean('general_id_mode')->default(0);
			$table->string('general_id_custom_attribute');
			$table->boolean('search_by_magento_title_mode')->default(1);
			$table->boolean('condition_mode')->default(0);
			$table->string('condition_value');
			$table->string('condition_custom_attribute');
			$table->boolean('condition_note_mode')->default(0);
			$table->text('condition_note_value', 65535);
			$table->string('condition_note_custom_attribute');
			$table->boolean('shipping_standard_mode')->default(0);
			$table->decimal('shipping_standard_value', 12, 4)->unsigned();
			$table->string('shipping_standard_custom_attribute');
			$table->boolean('shipping_expedited_mode')->default(0);
			$table->decimal('shipping_expedited_value', 12, 4)->unsigned();
			$table->string('shipping_expedited_custom_attribute');
			$table->boolean('shipping_one_day_mode')->default(0);
			$table->decimal('shipping_one_day_value', 12, 4)->unsigned();
			$table->string('shipping_one_day_custom_attribute');
			$table->boolean('shipping_two_day_mode')->default(0);
			$table->decimal('shipping_two_day_value', 12, 4)->unsigned();
			$table->string('shipping_two_day_custom_attribute');
			$table->boolean('sku_mode')->default(0);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_buy_listing');
	}

}
