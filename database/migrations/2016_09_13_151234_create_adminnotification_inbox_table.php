<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateAdminnotificationInboxTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('adminnotification_inbox', function(Blueprint $table)
		{
			$table->increments('notification_id');
			$table->smallInteger('severity')->unsigned()->default(0)->index('IDX_ADMINNOTIFICATION_INBOX_SEVERITY');
			$table->timestamp('date_added')->default(DB::raw('CURRENT_TIMESTAMP'));
			$table->string('title');
			$table->text('description', 65535)->nullable();
			$table->string('url')->nullable();
			$table->smallInteger('is_read')->unsigned()->default(0)->index('IDX_ADMINNOTIFICATION_INBOX_IS_READ');
			$table->smallInteger('is_remove')->unsigned()->default(0)->index('IDX_ADMINNOTIFICATION_INBOX_IS_REMOVE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('adminnotification_inbox');
	}

}
