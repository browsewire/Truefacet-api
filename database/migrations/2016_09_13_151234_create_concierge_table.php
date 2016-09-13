<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateConciergeTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('concierge', function(Blueprint $table)
		{
			$table->integer('id', true);
			$table->string('parent_category_type')->nullable();
			$table->string('category')->nullable();
			$table->string('brand')->nullable();
			$table->string('description')->nullable();
			$table->string('email')->nullable();
			$table->string('mobile')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('concierge');
	}

}
