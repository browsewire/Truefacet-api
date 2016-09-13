<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCustomerEntityDatetimeTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('customer_entity_datetime', function(Blueprint $table)
		{
			$table->foreign('attribute_id', 'FK_CSTR_ENTT_DTIME_ATTR_ID_EAV_ATTR_ATTR_ID')->references('attribute_id')->on('eav_attribute')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('entity_type_id', 'FK_CSTR_ENTT_DTIME_ENTT_TYPE_ID_EAV_ENTT_TYPE_ENTT_TYPE_ID')->references('entity_type_id')->on('eav_entity_type')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('entity_id', 'FK_CUSTOMER_ENTITY_DATETIME_ENTITY_ID_CUSTOMER_ENTITY_ENTITY_ID')->references('entity_id')->on('customer_entity')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('customer_entity_datetime', function(Blueprint $table)
		{
			$table->dropForeign('FK_CSTR_ENTT_DTIME_ATTR_ID_EAV_ATTR_ATTR_ID');
			$table->dropForeign('FK_CSTR_ENTT_DTIME_ENTT_TYPE_ID_EAV_ENTT_TYPE_ENTT_TYPE_ID');
			$table->dropForeign('FK_CUSTOMER_ENTITY_DATETIME_ENTITY_ID_CUSTOMER_ENTITY_ENTITY_ID');
		});
	}

}
