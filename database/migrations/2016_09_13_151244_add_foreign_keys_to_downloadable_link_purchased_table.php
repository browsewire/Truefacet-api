<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToDownloadableLinkPurchasedTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('downloadable_link_purchased', function(Blueprint $table)
		{
			$table->foreign('customer_id', 'FK_DL_LNK_PURCHASED_CSTR_ID_CSTR_ENTT_ENTT_ID')->references('entity_id')->on('customer_entity')->onUpdate('CASCADE')->onDelete('SET NULL');
			$table->foreign('order_id', 'FK_DL_LNK_PURCHASED_ORDER_ID_SALES_FLAT_ORDER_ENTT_ID')->references('entity_id')->on('sales_flat_order')->onUpdate('CASCADE')->onDelete('SET NULL');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('downloadable_link_purchased', function(Blueprint $table)
		{
			$table->dropForeign('FK_DL_LNK_PURCHASED_CSTR_ID_CSTR_ENTT_ENTT_ID');
			$table->dropForeign('FK_DL_LNK_PURCHASED_ORDER_ID_SALES_FLAT_ORDER_ENTT_ID');
		});
	}

}
