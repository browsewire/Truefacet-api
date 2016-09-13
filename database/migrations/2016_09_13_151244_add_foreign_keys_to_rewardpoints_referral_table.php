<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToRewardpointsReferralTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('rewardpoints_referral', function(Blueprint $table)
		{
			$table->foreign('rewardpoints_referral_child_id', 'rewardpoints_referral_child_fk1')->references('entity_id')->on('customer_entity')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('rewardpoints_referral_parent_id', 'rewardpoints_referral_parent_fk')->references('entity_id')->on('customer_entity')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('rewardpoints_referral', function(Blueprint $table)
		{
			$table->dropForeign('rewardpoints_referral_child_fk1');
			$table->dropForeign('rewardpoints_referral_parent_fk');
		});
	}

}
