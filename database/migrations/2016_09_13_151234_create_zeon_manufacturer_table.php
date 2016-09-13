<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateZeonManufacturerTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('zeon_manufacturer', function(Blueprint $table)
		{
			$table->increments('manufacturer_id');
			$table->integer('manufacturer')->unsigned()->default(0)->index('IDX_ZEON_MANUFACTURER_OPTION_ID');
			$table->smallInteger('status');
			$table->smallInteger('is_display_home');
			$table->string('identifier')->nullable();
			$table->string('manufacturer_logo')->nullable();
			$table->string('manufacturer_banner')->nullable();
			$table->text('description', 65535);
			$table->smallInteger('sort_order')->nullable();
			$table->text('meta_keywords', 65535)->nullable();
			$table->text('meta_description', 65535)->nullable();
			$table->dateTime('creation_time')->nullable();
			$table->dateTime('update_time')->nullable();
			$table->smallInteger('includein_navigation')->nullable();
			$table->string('navigation_image')->nullable();
			$table->string('meta_title')->nullable();
			$table->text('blog_description', 65535)->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('zeon_manufacturer');
	}

}
