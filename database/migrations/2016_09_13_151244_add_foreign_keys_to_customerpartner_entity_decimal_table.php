<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCustomerpartnerEntityDecimalTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('customerpartner_entity_decimal', function(Blueprint $table)
		{
			$table->foreign('attribute_id', 'FK_CUSTOMERPARTNER_DECIMAL_ATTRIBUTE')->references('attribute_id')->on('eav_attribute')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('entity_id', 'FK_CUSTOMERPARTNER_DECIMAL_ENTITY')->references('entity_id')->on('customerpartner_entity')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('entity_type_id', 'FK_CUSTOMERPARTNER_DECIMAL_ENTITY_TYPE')->references('entity_type_id')->on('eav_entity_type')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('customerpartner_entity_decimal', function(Blueprint $table)
		{
			$table->dropForeign('FK_CUSTOMERPARTNER_DECIMAL_ATTRIBUTE');
			$table->dropForeign('FK_CUSTOMERPARTNER_DECIMAL_ENTITY');
			$table->dropForeign('FK_CUSTOMERPARTNER_DECIMAL_ENTITY_TYPE');
		});
	}

}
