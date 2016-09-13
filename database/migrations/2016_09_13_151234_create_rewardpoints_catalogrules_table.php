<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateRewardpointsCatalogrulesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('rewardpoints_catalogrules', function(Blueprint $table)
		{
			$table->increments('rule_id');
			$table->string('title', 166);
			$table->integer('status');
			$table->string('website_ids')->nullable();
			$table->string('customer_group_ids')->nullable();
			$table->integer('action_type')->nullable();
			$table->text('conditions_serialized', 16777215);
			$table->date('from_date')->nullable();
			$table->date('to_date')->nullable();
			$table->text('labels', 65535)->nullable();
			$table->text('labels_summary', 65535)->nullable();
			$table->integer('sort_order')->unsigned()->default(0);
			$table->integer('points');
			$table->boolean('rule_type')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('rewardpoints_catalogrules');
	}

}
