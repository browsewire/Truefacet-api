<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCatalogProductRelationTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('catalog_product_relation', function(Blueprint $table)
		{
			$table->foreign('child_id', 'FK_CAT_PRD_RELATION_CHILD_ID_CAT_PRD_ENTT_ENTT_ID')->references('entity_id')->on('catalog_product_entity')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('parent_id', 'FK_CAT_PRD_RELATION_PARENT_ID_CAT_PRD_ENTT_ENTT_ID')->references('entity_id')->on('catalog_product_entity')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('catalog_product_relation', function(Blueprint $table)
		{
			$table->dropForeign('FK_CAT_PRD_RELATION_CHILD_ID_CAT_PRD_ENTT_ENTT_ID');
			$table->dropForeign('FK_CAT_PRD_RELATION_PARENT_ID_CAT_PRD_ENTT_ENTT_ID');
		});
	}

}
