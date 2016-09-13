<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCmsBlockTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('cms_block', function(Blueprint $table)
		{
			$table->smallInteger('block_id', true);
			$table->string('title');
			$table->string('identifier');
			$table->text('content', 16777215)->nullable();
			$table->dateTime('creation_time')->nullable();
			$table->dateTime('update_time')->nullable();
			$table->smallInteger('is_active')->default(1);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('cms_block');
	}

}
