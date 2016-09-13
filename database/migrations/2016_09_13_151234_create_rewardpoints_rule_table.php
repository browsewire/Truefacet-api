<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateRewardpointsRuleTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('rewardpoints_rule', function(Blueprint $table)
		{
			$table->integer('rewardpoints_rule_id', true);
			$table->string('rewardpoints_rule_name');
			$table->string('rewardpoints_rule_type', 60);
			$table->text('rewardpoints_rule_test', 65535);
			$table->string('rewardpoints_rule_operator', 50);
			$table->integer('rewardpoints_rule_points');
			$table->boolean('rewardpoints_rule_extra');
			$table->text('website_ids', 65535)->nullable();
			$table->date('rewardpoints_rule_start')->nullable();
			$table->date('rewardpoints_rule_end')->nullable();
			$table->boolean('rewardpoints_rule_activated');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('rewardpoints_rule');
	}

}
