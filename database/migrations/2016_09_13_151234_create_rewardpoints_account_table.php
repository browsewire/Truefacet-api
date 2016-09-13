<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateRewardpointsAccountTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('rewardpoints_account', function(Blueprint $table)
		{
			$table->increments('rewardpoints_account_id');
			$table->integer('customer_id')->unsigned()->default(0)->index('customer_id');
			$table->text('store_id', 65535)->nullable();
			$table->string('order_id', 60)->default('0')->index('FK_sales_order_ENTITY_STORE');
			$table->integer('points_current')->unsigned()->nullable()->default(0);
			$table->integer('points_spent')->unsigned()->nullable()->default(0);
			$table->string('rewardpoints_description')->nullable();
			$table->integer('rewardpoints_linker')->nullable()->index('rewardpoints_linker');
			$table->date('date_start')->nullable();
			$table->date('date_end')->nullable();
			$table->float('convertion_rate', 10, 0)->nullable();
			$table->integer('rewardpoints_referral_id')->nullable();
			$table->string('rewardpoints_status')->nullable()->index('rewardpoints_status');
			$table->string('rewardpoints_state')->nullable()->index('rewardpoints_state');
			$table->dateTime('date_order')->nullable();
			$table->dateTime('date_insertion')->nullable();
			$table->date('period')->nullable();
			$table->string('object_name')->nullable()->index('object_name');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('rewardpoints_account');
	}

}
