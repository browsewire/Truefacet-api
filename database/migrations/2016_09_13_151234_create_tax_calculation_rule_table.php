<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateTaxCalculationRuleTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('tax_calculation_rule', function(Blueprint $table)
		{
			$table->integer('tax_calculation_rule_id', true);
			$table->string('code')->index('IDX_TAX_CALCULATION_RULE_CODE');
			$table->integer('priority');
			$table->integer('position');
			$table->integer('calculate_subtotal');
			$table->index(['priority','position','tax_calculation_rule_id'], 'IDX_TAX_CALC_RULE_PRIORITY_POSITION_TAX_CALC_RULE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('tax_calculation_rule');
	}

}
