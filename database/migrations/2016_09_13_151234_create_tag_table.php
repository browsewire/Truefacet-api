<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateTagTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('tag', function(Blueprint $table)
		{
			$table->increments('tag_id');
			$table->string('name')->nullable();
			$table->smallInteger('status')->default(0);
			$table->integer('first_customer_id')->unsigned()->nullable()->index('FK_TAG_FIRST_CUSTOMER_ID_CUSTOMER_ENTITY_ENTITY_ID');
			$table->smallInteger('first_store_id')->unsigned()->nullable()->index('FK_TAG_FIRST_STORE_ID_CORE_STORE_STORE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('tag');
	}

}
