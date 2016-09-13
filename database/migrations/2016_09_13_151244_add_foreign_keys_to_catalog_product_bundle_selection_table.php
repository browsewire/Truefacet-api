<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCatalogProductBundleSelectionTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('catalog_product_bundle_selection', function(Blueprint $table)
		{
			$table->foreign('option_id', 'FK_CAT_PRD_BNDL_SELECTION_OPT_ID_CAT_PRD_BNDL_OPT_OPT_ID')->references('option_id')->on('catalog_product_bundle_option')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('product_id', 'FK_CAT_PRD_BNDL_SELECTION_PRD_ID_CAT_PRD_ENTT_ENTT_ID')->references('entity_id')->on('catalog_product_entity')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('catalog_product_bundle_selection', function(Blueprint $table)
		{
			$table->dropForeign('FK_CAT_PRD_BNDL_SELECTION_OPT_ID_CAT_PRD_BNDL_OPT_OPT_ID');
			$table->dropForeign('FK_CAT_PRD_BNDL_SELECTION_PRD_ID_CAT_PRD_ENTT_ENTT_ID');
		});
	}

}
