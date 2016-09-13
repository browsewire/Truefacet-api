<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCoreTranslateTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('core_translate', function(Blueprint $table)
		{
			$table->increments('key_id');
			$table->string('string')->default('Translate String');
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_CORE_TRANSLATE_STORE_ID');
			$table->string('translate')->nullable();
			$table->string('locale', 20)->default('en_US');
			$table->bigInteger('crc_string')->default(1591228201);
			$table->unique(['store_id','locale','crc_string','string'], 'UNQ_CORE_TRANSLATE_STORE_ID_LOCALE_CRC_STRING_STRING');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('core_translate');
	}

}
