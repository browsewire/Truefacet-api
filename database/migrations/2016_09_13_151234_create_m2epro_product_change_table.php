<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproProductChangeTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_product_change', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('product_id')->unsigned()->index('product_id');
			$table->integer('store_id')->unsigned()->nullable()->index('store_id');
			$table->string('action')->index('action');
			$table->string('attribute')->nullable()->index('attribute');
			$table->text('value_old')->nullable();
			$table->text('value_new')->nullable();
			$table->boolean('creator_type')->index('creator_type');
			$table->integer('count_changes')->unsigned()->nullable();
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
		Schema::drop('m2epro_product_change');
	}

}
