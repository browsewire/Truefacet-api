<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateAmShopbyPageTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('am_shopby_page', function(Blueprint $table)
		{
			$table->increments('page_id');
			$table->boolean('num');
			$table->boolean('use_cat');
			$table->string('url');
			$table->string('cms_block');
			$table->string('title');
			$table->string('meta_title');
			$table->text('meta_descr', 65535);
			$table->text('cond', 65535);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('am_shopby_page');
	}

}
