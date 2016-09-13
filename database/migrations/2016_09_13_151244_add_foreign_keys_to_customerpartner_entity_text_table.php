<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCustomerpartnerEntityTextTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('customerpartner_entity_text', function(Blueprint $table)
		{
			$table->foreign('attribute_id', 'FK_CUSTOMERPARTNER_TEXT_ATTRIBUTE')->references('attribute_id')->on('eav_attribute')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('entity_id', 'FK_CUSTOMERPARTNER_TEXT_ENTITY')->references('entity_id')->on('customerpartner_entity')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('entity_type_id', 'FK_CUSTOMERPARTNER_TEXT_ENTITY_TYPE')->references('entity_type_id')->on('eav_entity_type')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('customerpartner_entity_text', function(Blueprint $table)
		{
			$table->dropForeign('FK_CUSTOMERPARTNER_TEXT_ATTRIBUTE');
			$table->dropForeign('FK_CUSTOMERPARTNER_TEXT_ENTITY');
			$table->dropForeign('FK_CUSTOMERPARTNER_TEXT_ENTITY_TYPE');
		});
	}

}
