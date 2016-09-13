<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCoreCacheTagTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('core_cache_tag', function(Blueprint $table)
		{
			$table->string('tag', 100);
			$table->string('cache_id', 200)->index('IDX_CORE_CACHE_TAG_CACHE_ID');
			$table->primary(['tag','cache_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('core_cache_tag');
	}

}
