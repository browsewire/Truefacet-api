<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToDownloadableLinkPurchasedItemTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('downloadable_link_purchased_item', function(Blueprint $table)
		{
			$table->foreign('purchased_id', 'FK_46CC8E252307CE62F00A8F1887512A39')->references('purchased_id')->on('downloadable_link_purchased')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('order_item_id', 'FK_B219BF25756700DEE44550B21220ECCE')->references('item_id')->on('sales_flat_order_item')->onUpdate('CASCADE')->onDelete('SET NULL');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('downloadable_link_purchased_item', function(Blueprint $table)
		{
			$table->dropForeign('FK_46CC8E252307CE62F00A8F1887512A39');
			$table->dropForeign('FK_B219BF25756700DEE44550B21220ECCE');
		});
	}

}
