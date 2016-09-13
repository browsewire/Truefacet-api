<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateRewardpointsReferralTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('rewardpoints_referral', function(Blueprint $table)
		{
			$table->increments('rewardpoints_referral_id');
			$table->integer('rewardpoints_referral_parent_id')->unsigned()->index('FK_customer_entity');
			$table->integer('rewardpoints_referral_child_id')->unsigned()->nullable()->unique('son_id');
			$table->string('rewardpoints_referral_email')->default('')->unique('email');
			$table->string('rewardpoints_referral_name')->nullable();
			$table->boolean('rewardpoints_referral_status')->nullable()->default(0);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('rewardpoints_referral');
	}

}
