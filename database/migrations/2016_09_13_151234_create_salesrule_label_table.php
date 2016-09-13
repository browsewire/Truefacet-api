<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesruleLabelTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('salesrule_label', function(Blueprint $table)
		{
			$table->increments('label_id');
			$table->integer('rule_id')->unsigned()->index('IDX_SALESRULE_LABEL_RULE_ID');
			$table->smallInteger('store_id')->unsigned()->index('IDX_SALESRULE_LABEL_STORE_ID');
			$table->string('label')->nullable();
			$table->unique(['rule_id','store_id'], 'UNQ_SALESRULE_LABEL_RULE_ID_STORE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('salesrule_label');
	}

}
