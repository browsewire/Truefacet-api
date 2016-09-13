<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayListingAutoCategoryTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_listing_auto_category', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('listing_id')->unsigned()->index('listing_id');
			$table->integer('group_id')->unsigned()->index('group_id');
			$table->integer('category_id')->unsigned()->index('category_id');
			$table->boolean('adding_mode')->default(0);
			$table->integer('adding_template_category_id')->unsigned()->nullable()->index('adding_template_category_id');
			$table->integer('adding_template_other_category_id')->unsigned()->nullable()->index('adding_template_other_category_id');
			$table->boolean('deleting_mode')->default(0);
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
		Schema::drop('m2epro_ebay_listing_auto_category');
	}

}
