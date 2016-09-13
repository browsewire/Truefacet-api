<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayAccountStoreCategoryTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_account_store_category', function(Blueprint $table)
		{
			$table->integer('account_id')->unsigned();
			$table->decimal('category_id', 20, 0)->unsigned();
			$table->decimal('parent_id', 20, 0)->unsigned()->index('parent_id');
			$table->string('title', 200)->index('title');
			$table->boolean('is_leaf')->default(0);
			$table->integer('sorder')->unsigned()->index('sorder');
			$table->primary(['account_id','category_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_ebay_account_store_category');
	}

}
