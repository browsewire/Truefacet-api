<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateUnbxdRecommendationConfTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('unbxd_recommendation_conf', function(Blueprint $table)
		{
			$table->increments('id');
			$table->smallInteger('website_id')->unsigned();
			$table->string('key', 50)->default('');
			$table->string('value', 50)->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('unbxd_recommendation_conf');
	}

}
