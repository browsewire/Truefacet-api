<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCmsPageTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('cms_page', function(Blueprint $table)
		{
			$table->smallInteger('page_id', true);
			$table->string('title')->nullable();
			$table->string('root_template')->nullable();
			$table->text('meta_keywords', 65535)->nullable();
			$table->text('meta_description', 65535)->nullable();
			$table->string('identifier', 100)->index('IDX_CMS_PAGE_IDENTIFIER');
			$table->string('content_heading')->nullable();
			$table->text('content', 16777215)->nullable();
			$table->dateTime('creation_time')->nullable();
			$table->dateTime('update_time')->nullable();
			$table->smallInteger('is_active')->default(1);
			$table->smallInteger('sort_order')->default(0);
			$table->text('layout_update_xml', 65535)->nullable();
			$table->string('custom_theme', 100)->nullable();
			$table->string('custom_root_template')->nullable();
			$table->text('custom_layout_update_xml', 65535)->nullable();
			$table->date('custom_theme_from')->nullable();
			$table->date('custom_theme_to')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('cms_page');
	}

}
