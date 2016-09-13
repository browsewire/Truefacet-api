<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateTagPropertiesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('tag_properties', function(Blueprint $table)
		{
			$table->integer('tag_id')->unsigned()->default(0);
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_TAG_PROPERTIES_STORE_ID');
			$table->integer('base_popularity')->unsigned()->default(0);
			$table->primary(['tag_id','store_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('tag_properties');
	}

}
