<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesruleTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('salesrule', function(Blueprint $table)
		{
			$table->increments('rule_id');
			$table->string('name')->nullable();
			$table->text('description', 65535)->nullable();
			$table->date('from_date')->nullable();
			$table->date('to_date')->nullable();
			$table->integer('uses_per_customer')->default(0);
			$table->smallInteger('is_active')->default(0);
			$table->text('conditions_serialized', 16777215)->nullable();
			$table->text('actions_serialized', 16777215)->nullable();
			$table->smallInteger('stop_rules_processing')->default(1);
			$table->smallInteger('is_advanced')->unsigned()->default(1);
			$table->text('product_ids', 65535)->nullable();
			$table->integer('sort_order')->unsigned()->default(0);
			$table->string('simple_action', 32)->nullable();
			$table->decimal('discount_amount', 12, 4)->default(0.0000);
			$table->decimal('discount_qty', 12, 4)->nullable();
			$table->integer('discount_step')->unsigned()->default(0);
			$table->smallInteger('simple_free_shipping')->unsigned()->default(0);
			$table->smallInteger('apply_to_shipping')->unsigned()->default(0);
			$table->integer('times_used')->unsigned()->default(0);
			$table->smallInteger('is_rss')->default(0);
			$table->smallInteger('coupon_type')->unsigned()->default(1);
			$table->smallInteger('use_auto_generation')->default(0);
			$table->integer('uses_per_coupon')->default(0);
			$table->index(['is_active','sort_order','to_date','from_date'], 'IDX_SALESRULE_IS_ACTIVE_SORT_ORDER_TO_DATE_FROM_DATE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('salesrule');
	}

}
