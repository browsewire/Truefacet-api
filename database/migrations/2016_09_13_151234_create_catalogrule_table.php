<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogruleTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalogrule', function(Blueprint $table)
		{
			$table->increments('rule_id');
			$table->string('name')->nullable();
			$table->text('description', 65535)->nullable();
			$table->date('from_date')->nullable();
			$table->date('to_date')->nullable();
			$table->smallInteger('is_active')->default(0);
			$table->text('conditions_serialized', 16777215)->nullable();
			$table->text('actions_serialized', 16777215)->nullable();
			$table->smallInteger('stop_rules_processing')->default(1);
			$table->integer('sort_order')->unsigned()->default(0);
			$table->string('simple_action', 32)->nullable();
			$table->decimal('discount_amount', 12, 4)->default(0.0000);
			$table->smallInteger('sub_is_enable')->unsigned()->default(0);
			$table->string('sub_simple_action', 32)->nullable();
			$table->decimal('sub_discount_amount', 12, 4)->default(0.0000);
			$table->index(['is_active','sort_order','to_date','from_date'], 'IDX_CATALOGRULE_IS_ACTIVE_SORT_ORDER_TO_DATE_FROM_DATE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalogrule');
	}

}
