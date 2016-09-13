<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayDictionaryCategoryTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_dictionary_category', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('marketplace_id')->unsigned()->index('marketplace_id');
			$table->integer('category_id')->unsigned()->index('category_id');
			$table->string('title')->index('title');
			$table->integer('parent_category_id')->unsigned()->default(0)->index('parent_category_id');
			$table->boolean('level')->default(0)->index('level');
			$table->boolean('is_leaf')->default(0)->index('is_leaf');
			$table->text('features')->nullable();
			$table->text('item_specifics')->nullable();
			$table->integer('attribute_set_id')->unsigned()->nullable()->index('attribute_set_id');
			$table->text('attribute_set')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_ebay_dictionary_category');
	}

}
