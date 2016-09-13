<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateDeletedproductTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('deletedproduct', function(Blueprint $table)
		{
			$table->integer('id', true);
			$table->string('user_emailid', 50)->nullable();
			$table->string('sku', 50)->nullable();
			$table->string('ebay_itemid', 100)->nullable();
			$table->string('ebay_sku', 100)->nullable();
			$table->string('ebay_relistparentid', 100)->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('deletedproduct');
	}

}
