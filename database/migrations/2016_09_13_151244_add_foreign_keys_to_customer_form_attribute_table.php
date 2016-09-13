<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCustomerFormAttributeTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('customer_form_attribute', function(Blueprint $table)
		{
			$table->foreign('attribute_id', 'FK_CSTR_FORM_ATTR_ATTR_ID_EAV_ATTR_ATTR_ID')->references('attribute_id')->on('eav_attribute')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('customer_form_attribute', function(Blueprint $table)
		{
			$table->dropForeign('FK_CSTR_FORM_ATTR_ATTR_ID_EAV_ATTR_ATTR_ID');
		});
	}

}
