<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateAmShopbyFilterTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('am_shopby_filter', function(Blueprint $table)
		{
			$table->increments('filter_id');
			$table->integer('attribute_id')->unsigned()->index('attribute_id');
			$table->smallInteger('max_options');
			$table->boolean('sort_by');
			$table->boolean('display_type');
			$table->boolean('hide_counts');
			$table->boolean('is_folded');
			$table->boolean('show_on_list');
			$table->boolean('show_on_view');
			$table->string('exclude_from');
			$table->boolean('single_choice');
			$table->boolean('collapsed');
			$table->boolean('seo_noindex');
			$table->boolean('seo_nofollow');
			$table->boolean('seo_rel');
			$table->string('depend_on');
			$table->text('comment', 65535);
			$table->string('block_pos');
			$table->string('backend_type', 45)->default('');
			$table->boolean('slider_type');
			$table->boolean('from_to_widget');
			$table->string('value_label', 16);
			$table->integer('range');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('am_shopby_filter');
	}

}
