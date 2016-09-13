<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCatalogruleWebsiteTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('catalogrule_website', function(Blueprint $table)
		{
			$table->foreign('rule_id', 'FK_CATALOGRULE_WEBSITE_RULE_ID_CATALOGRULE_RULE_ID')->references('rule_id')->on('catalogrule')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('website_id', 'FK_CATALOGRULE_WEBSITE_WEBSITE_ID_CORE_WEBSITE_WEBSITE_ID')->references('website_id')->on('core_website')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('catalogrule_website', function(Blueprint $table)
		{
			$table->dropForeign('FK_CATALOGRULE_WEBSITE_RULE_ID_CATALOGRULE_RULE_ID');
			$table->dropForeign('FK_CATALOGRULE_WEBSITE_WEBSITE_ID_CORE_WEBSITE_WEBSITE_ID');
		});
	}

}
