<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateDirectoryCurrencyRateTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('directory_currency_rate', function(Blueprint $table)
		{
			$table->string('currency_from', 3);
			$table->string('currency_to', 3)->index('IDX_DIRECTORY_CURRENCY_RATE_CURRENCY_TO');
			$table->decimal('rate', 24, 12)->default(0.000000000000);
			$table->primary(['currency_from','currency_to']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('directory_currency_rate');
	}

}
