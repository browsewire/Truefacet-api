<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproAmazonTemplateNewProductSpecificTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_amazon_template_new_product_specific', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('template_new_product_id')->unsigned()->index('template_new_product_id');
			$table->string('xpath');
			$table->string('mode', 25);
			$table->string('recommended_value')->nullable();
			$table->string('custom_value')->nullable();
			$table->string('custom_attribute')->nullable();
			$table->string('type', 25)->nullable();
			$table->text('attributes', 65535)->nullable();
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
		Schema::drop('m2epro_amazon_template_new_product_specific');
	}

}
