<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCoreCacheTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('core_cache', function(Blueprint $table)
		{
			$table->string('id', 200)->primary();
			$table->binary('data', 16777215)->nullable();
			$table->integer('create_time')->nullable();
			$table->integer('update_time')->nullable();
			$table->integer('expire_time')->nullable()->index('IDX_CORE_CACHE_EXPIRE_TIME');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('core_cache');
	}

}
