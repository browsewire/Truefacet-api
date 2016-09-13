<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateXmlconnectApplicationTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('xmlconnect_application', function(Blueprint $table)
		{
			$table->smallInteger('application_id', true)->unsigned();
			$table->string('name');
			$table->string('code', 32)->unique('UNQ_XMLCONNECT_APPLICATION_CODE');
			$table->string('type', 32);
			$table->smallInteger('store_id')->unsigned()->nullable()->index('FK_XMLCONNECT_APPLICATION_STORE_ID_CORE_STORE_STORE_ID');
			$table->date('active_from')->nullable();
			$table->date('active_to')->nullable();
			$table->dateTime('updated_at')->nullable();
			$table->smallInteger('status')->unsigned()->default(0);
			$table->smallInteger('browsing_mode')->unsigned()->nullable()->default(0);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('xmlconnect_application');
	}

}
