<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateAmShopbyValueTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('am_shopby_value', function(Blueprint $table)
		{
			$table->increments('value_id');
			$table->integer('option_id')->unsigned()->index('option_id');
			$table->integer('filter_id')->unsigned()->index('filter_id');
			$table->boolean('is_featured');
			$table->string('img_small');
			$table->string('img_medium');
			$table->string('img_big');
			$table->string('meta_title');
			$table->text('meta_descr', 65535)->nullable();
			$table->string('title');
			$table->text('descr', 65535)->nullable();
			$table->string('cms_block')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('am_shopby_value');
	}

}
