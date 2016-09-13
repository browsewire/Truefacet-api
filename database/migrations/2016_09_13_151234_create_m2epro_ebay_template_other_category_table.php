<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayTemplateOtherCategoryTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_template_other_category', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('marketplace_id')->unsigned()->index('marketplace_id');
			$table->integer('account_id')->unsigned()->index('account_id');
			$table->integer('category_secondary_id')->unsigned();
			$table->string('category_secondary_path')->nullable();
			$table->boolean('category_secondary_mode')->default(2);
			$table->string('category_secondary_attribute');
			$table->decimal('store_category_main_id', 20, 0)->unsigned();
			$table->string('store_category_main_path')->nullable();
			$table->boolean('store_category_main_mode')->default(0);
			$table->string('store_category_main_attribute');
			$table->decimal('store_category_secondary_id', 20, 0)->unsigned();
			$table->string('store_category_secondary_path')->nullable();
			$table->boolean('store_category_secondary_mode')->default(0);
			$table->string('store_category_secondary_attribute');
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
		Schema::drop('m2epro_ebay_template_other_category');
	}

}
