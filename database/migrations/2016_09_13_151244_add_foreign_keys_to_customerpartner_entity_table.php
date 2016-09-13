<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCustomerpartnerEntityTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('customerpartner_entity', function(Blueprint $table)
		{
			$table->foreign('store_id', 'FK_CUSTOMERPARTNER_ENTITY_STORE')->references('store_id')->on('core_store')->onUpdate('CASCADE')->onDelete('SET NULL');
			$table->foreign('website_id', 'FK_CUSTOMERPARTNER_WEBSITE')->references('website_id')->on('core_website')->onUpdate('CASCADE')->onDelete('SET NULL');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('customerpartner_entity', function(Blueprint $table)
		{
			$table->dropForeign('FK_CUSTOMERPARTNER_ENTITY_STORE');
			$table->dropForeign('FK_CUSTOMERPARTNER_WEBSITE');
		});
	}

}
