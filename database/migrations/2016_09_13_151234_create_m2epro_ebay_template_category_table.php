<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayTemplateCategoryTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_template_category', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('marketplace_id')->unsigned()->index('marketplace_id');
			$table->integer('category_main_id')->unsigned();
			$table->string('category_main_path')->nullable();
			$table->boolean('category_main_mode')->default(2);
			$table->string('category_main_attribute');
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
		Schema::drop('m2epro_ebay_template_category');
	}

}
