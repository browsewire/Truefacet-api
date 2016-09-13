<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproBuyTemplateNewProductAttributeTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_buy_template_new_product_attribute', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('template_new_product_id')->unsigned()->index('template_new_product_id');
			$table->string('attribute_name');
			$table->boolean('mode')->default(0);
			$table->text('recommended_value', 65535)->nullable();
			$table->text('custom_value', 65535)->nullable();
			$table->string('custom_attribute')->nullable();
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
		Schema::drop('m2epro_buy_template_new_product_attribute');
	}

}
