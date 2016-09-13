<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCouponAggregatedUpdatedTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('coupon_aggregated_updated', function(Blueprint $table)
		{
			$table->foreign('store_id', 'FK_COUPON_AGGREGATED_UPDATED_STORE_ID_CORE_STORE_STORE_ID')->references('store_id')->on('core_store')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('coupon_aggregated_updated', function(Blueprint $table)
		{
			$table->dropForeign('FK_COUPON_AGGREGATED_UPDATED_STORE_ID_CORE_STORE_STORE_ID');
		});
	}

}
