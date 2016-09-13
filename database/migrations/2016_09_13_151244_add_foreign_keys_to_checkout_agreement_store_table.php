<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCheckoutAgreementStoreTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('checkout_agreement_store', function(Blueprint $table)
		{
			$table->foreign('store_id', 'FK_CHECKOUT_AGREEMENT_STORE_STORE_ID_CORE_STORE_STORE_ID')->references('store_id')->on('core_store')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('agreement_id', 'FK_CHKT_AGRT_STORE_AGRT_ID_CHKT_AGRT_AGRT_ID')->references('agreement_id')->on('checkout_agreement')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('checkout_agreement_store', function(Blueprint $table)
		{
			$table->dropForeign('FK_CHECKOUT_AGREEMENT_STORE_STORE_ID_CORE_STORE_STORE_ID');
			$table->dropForeign('FK_CHKT_AGRT_STORE_AGRT_ID_CHKT_AGRT_AGRT_ID');
		});
	}

}
