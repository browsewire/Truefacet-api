<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproBuyDictionaryCategoryTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_buy_dictionary_category', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('category_id')->unsigned()->index('category_id');
			$table->integer('node_id')->unsigned()->index('node_id');
			$table->string('native_id')->nullable()->index('native_id');
			$table->integer('parent_category_id')->unsigned()->nullable()->index('parent_category_id');
			$table->string('title')->index('title');
			$table->string('path')->index('path');
			$table->boolean('is_listable')->default(0)->index('is_listable');
			$table->text('attributes')->nullable();
			$table->integer('sorder')->unsigned()->index('sorder');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_buy_dictionary_category');
	}

}
