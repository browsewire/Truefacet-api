<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCatalogruleProductTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('catalogrule_product', function(Blueprint $table)
		{
			$table->foreign('rule_id', 'FK_CATALOGRULE_PRODUCT_RULE_ID_CATALOGRULE_RULE_ID')->references('rule_id')->on('catalogrule')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('website_id', 'FK_CATALOGRULE_PRODUCT_WEBSITE_ID_CORE_WEBSITE_WEBSITE_ID')->references('website_id')->on('core_website')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('customer_group_id', 'FK_CATRULE_PRD_CSTR_GROUP_ID_CSTR_GROUP_CSTR_GROUP_ID')->references('customer_group_id')->on('customer_group')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('product_id', 'FK_CATRULE_PRD_PRD_ID_CAT_PRD_ENTT_ENTT_ID')->references('entity_id')->on('catalog_product_entity')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('catalogrule_product', function(Blueprint $table)
		{
			$table->dropForeign('FK_CATALOGRULE_PRODUCT_RULE_ID_CATALOGRULE_RULE_ID');
			$table->dropForeign('FK_CATALOGRULE_PRODUCT_WEBSITE_ID_CORE_WEBSITE_WEBSITE_ID');
			$table->dropForeign('FK_CATRULE_PRD_CSTR_GROUP_ID_CSTR_GROUP_CSTR_GROUP_ID');
			$table->dropForeign('FK_CATRULE_PRD_PRD_ID_CAT_PRD_ENTT_ENTT_ID');
		});
	}

}
