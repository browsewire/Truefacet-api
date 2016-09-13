<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateTaxCalculationRateTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('tax_calculation_rate', function(Blueprint $table)
		{
			$table->integer('tax_calculation_rate_id', true);
			$table->string('tax_country_id', 2);
			$table->integer('tax_region_id');
			$table->string('tax_postcode', 21)->nullable();
			$table->string('code')->index('IDX_TAX_CALCULATION_RATE_CODE');
			$table->decimal('rate', 12, 4)->default(0.0000);
			$table->smallInteger('zip_is_range')->nullable();
			$table->integer('zip_from')->unsigned()->nullable();
			$table->integer('zip_to')->unsigned()->nullable();
			$table->index(['tax_country_id','tax_region_id','tax_postcode'], 'IDX_TAX_CALC_RATE_TAX_COUNTRY_ID_TAX_REGION_ID_TAX_POSTCODE');
			$table->index(['tax_calculation_rate_id','tax_country_id','tax_region_id','zip_is_range','tax_postcode'], 'CA799F1E2CB843495F601E56C84A626D');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('tax_calculation_rate');
	}

}
