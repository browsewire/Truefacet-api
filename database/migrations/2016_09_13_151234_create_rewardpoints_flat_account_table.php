<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateRewardpointsFlatAccountTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('rewardpoints_flat_account', function(Blueprint $table)
		{
			$table->increments('flat_account_id');
			$table->integer('user_id')->unsigned()->index('FK_customer_rewardpoints');
			$table->integer('store_id')->unsigned()->nullable();
			$table->integer('points_collected')->default(0);
			$table->integer('points_used')->default(0);
			$table->integer('points_waiting')->default(0);
			$table->integer('points_current')->default(0);
			$table->integer('points_lost')->default(0);
			$table->integer('notification_qty')->unsigned()->default(0);
			$table->dateTime('notification_date')->nullable();
			$table->date('last_check')->nullable();
			$table->unique(['user_id','store_id'], 'IDX_REWARD_USER_STORE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('rewardpoints_flat_account');
	}

}
