<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateBrontoNewsItemTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('bronto_news_item', function(Blueprint $table)
		{
			$table->increments('item_id');
			$table->string('link')->index('IDX_BRONTO_NEWS_ITEM_LINK');
			$table->string('title')->index('IDX_BRONTO_NEWS_ITEM_TITLE');
			$table->text('description', 65535);
			$table->dateTime('pub_date');
			$table->string('type', 20)->index('IDX_BRONTO_NEWS_ITEM_TYPE');
			$table->integer('notification_id')->unsigned()->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('bronto_news_item');
	}

}
