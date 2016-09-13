<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreatePersistentSessionTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('persistent_session', function(Blueprint $table)
		{
			$table->increments('persistent_id');
			$table->string('key', 50)->unique('IDX_PERSISTENT_SESSION_KEY');
			$table->integer('customer_id')->unsigned()->nullable()->unique('IDX_PERSISTENT_SESSION_CUSTOMER_ID');
			$table->smallInteger('website_id')->unsigned()->default(0)->index('FK_PERSISTENT_SESSION_WEBSITE_ID_CORE_WEBSITE_WEBSITE_ID');
			$table->text('info', 65535)->nullable();
			$table->dateTime('updated_at')->nullable()->index('IDX_PERSISTENT_SESSION_UPDATED_AT');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('persistent_session');
	}

}
