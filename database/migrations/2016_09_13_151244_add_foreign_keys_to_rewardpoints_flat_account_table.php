<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToRewardpointsFlatAccountTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('rewardpoints_flat_account', function(Blueprint $table)
		{
			$table->foreign('user_id', 'FK_REWARDPOINTS_FLAT_CUSTOMER')->references('entity_id')->on('customer_entity')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('rewardpoints_flat_account', function(Blueprint $table)
		{
			$table->dropForeign('FK_REWARDPOINTS_FLAT_CUSTOMER');
		});
	}

}
