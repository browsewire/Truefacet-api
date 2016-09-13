<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproAmazonTemplateNewProductTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_amazon_template_new_product', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('marketplace_id')->unsigned()->index('marketplace_id');
			$table->string('xsd_hash');
			$table->string('node_title');
			$table->string('category_path');
			$table->string('identifiers');
			$table->string('registered_parameter', 25)->nullable();
			$table->boolean('worldwide_id_mode')->nullable()->default(0);
			$table->string('worldwide_id_custom_attribute')->nullable();
			$table->boolean('item_package_quantity_mode')->nullable()->default(0);
			$table->string('item_package_quantity_custom_value')->nullable();
			$table->string('item_package_quantity_custom_attribute')->nullable();
			$table->boolean('number_of_items_mode')->nullable()->default(0);
			$table->string('number_of_items_custom_value')->nullable();
			$table->string('number_of_items_custom_attribute')->nullable();
			$table->dateTime('update_date')->nullable();
			$table->dateTime('create_date')->nullable();
			$table->string('title')->default('Default');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_amazon_template_new_product');
	}

}
