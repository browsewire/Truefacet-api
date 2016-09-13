<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayTemplateCategorySpecificTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_template_category_specific', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('template_category_id')->unsigned()->index('template_category_id');
			$table->boolean('mode')->default(1);
			$table->integer('mode_relation_id')->unsigned();
			$table->string('attribute_id');
			$table->string('attribute_title');
			$table->boolean('value_mode')->default(0);
			$table->text('value_ebay_recommended')->nullable();
			$table->string('value_custom_value')->nullable();
			$table->string('value_custom_attribute')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_ebay_template_category_specific');
	}

}
