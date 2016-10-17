<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCustomerEavAttributeWebsiteTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('customer_eav_attribute_website', function(Blueprint $table)
		{
			$table->foreign('attribute_id', 'FK_CSTR_EAV_ATTR_WS_ATTR_ID_EAV_ATTR_ATTR_ID')->references('attribute_id')->on('eav_attribute')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('website_id', 'FK_CSTR_EAV_ATTR_WS_WS_ID_CORE_WS_WS_ID')->references('website_id')->on('core_website')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('customer_eav_attribute_website', function(Blueprint $table)
		{
			$table->dropForeign('FK_CSTR_EAV_ATTR_WS_ATTR_ID_EAV_ATTR_ATTR_ID');
			$table->dropForeign('FK_CSTR_EAV_ATTR_WS_WS_ID_CORE_WS_WS_ID');
		});
	}

}
