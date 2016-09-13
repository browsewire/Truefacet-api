<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateTaxCalculationRateTitleTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('tax_calculation_rate_title', function(Blueprint $table)
		{
			$table->integer('tax_calculation_rate_title_id', true);
			$table->integer('tax_calculation_rate_id')->index('IDX_TAX_CALCULATION_RATE_TITLE_TAX_CALCULATION_RATE_ID');
			$table->smallInteger('store_id')->unsigned()->index('IDX_TAX_CALCULATION_RATE_TITLE_STORE_ID');
			$table->string('value');
			$table->index(['tax_calculation_rate_id','store_id'], 'IDX_TAX_CALCULATION_RATE_TITLE_TAX_CALCULATION_RATE_ID_STORE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('tax_calculation_rate_title');
	}

}
