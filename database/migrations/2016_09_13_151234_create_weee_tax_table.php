<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateWeeeTaxTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('weee_tax', function(Blueprint $table)
		{
			$table->integer('value_id', true);
			$table->smallInteger('website_id')->unsigned()->default(0)->index('IDX_WEEE_TAX_WEBSITE_ID');
			$table->integer('entity_id')->unsigned()->default(0)->index('IDX_WEEE_TAX_ENTITY_ID');
			$table->string('country', 2)->nullable()->index('IDX_WEEE_TAX_COUNTRY');
			$table->decimal('value', 12, 4)->default(0.0000);
			$table->string('state')->default('*');
			$table->smallInteger('attribute_id')->unsigned()->index('IDX_WEEE_TAX_ATTRIBUTE_ID');
			$table->smallInteger('entity_type_id')->unsigned();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('weee_tax');
	}

}
