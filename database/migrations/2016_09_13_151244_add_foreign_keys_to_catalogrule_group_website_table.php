<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCatalogruleGroupWebsiteTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('catalogrule_group_website', function(Blueprint $table)
		{
			$table->foreign('rule_id', 'FK_CATALOGRULE_GROUP_WEBSITE_RULE_ID_CATALOGRULE_RULE_ID')->references('rule_id')->on('catalogrule')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('website_id', 'FK_CATALOGRULE_GROUP_WEBSITE_WEBSITE_ID_CORE_WEBSITE_WEBSITE_ID')->references('website_id')->on('core_website')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('customer_group_id', 'FK_CATRULE_GROUP_WS_CSTR_GROUP_ID_CSTR_GROUP_CSTR_GROUP_ID')->references('customer_group_id')->on('customer_group')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('catalogrule_group_website', function(Blueprint $table)
		{
			$table->dropForeign('FK_CATALOGRULE_GROUP_WEBSITE_RULE_ID_CATALOGRULE_RULE_ID');
			$table->dropForeign('FK_CATALOGRULE_GROUP_WEBSITE_WEBSITE_ID_CORE_WEBSITE_WEBSITE_ID');
			$table->dropForeign('FK_CATRULE_GROUP_WS_CSTR_GROUP_ID_CSTR_GROUP_CSTR_GROUP_ID');
		});
	}

}
