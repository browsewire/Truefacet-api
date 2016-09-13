<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateTaxCalculationTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('tax_calculation', function(Blueprint $table)
		{
			$table->integer('tax_calculation_rate_id')->index('IDX_TAX_CALCULATION_TAX_CALCULATION_RATE_ID');
			$table->integer('tax_calculation_rule_id')->index('IDX_TAX_CALCULATION_TAX_CALCULATION_RULE_ID');
			$table->smallInteger('customer_tax_class_id')->index('IDX_TAX_CALCULATION_CUSTOMER_TAX_CLASS_ID');
			$table->smallInteger('product_tax_class_id')->index('IDX_TAX_CALCULATION_PRODUCT_TAX_CLASS_ID');
			$table->integer('tax_calculation_id', true);
			$table->index(['tax_calculation_rate_id','customer_tax_class_id','product_tax_class_id'], 'IDX_TAX_CALC_TAX_CALC_RATE_ID_CSTR_TAX_CLASS_ID_PRD_TAX_CLASS_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('tax_calculation');
	}

}
