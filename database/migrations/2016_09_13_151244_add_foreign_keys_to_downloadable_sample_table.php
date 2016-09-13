<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToDownloadableSampleTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('downloadable_sample', function(Blueprint $table)
		{
			$table->foreign('product_id', 'FK_DL_SAMPLE_PRD_ID_CAT_PRD_ENTT_ENTT_ID')->references('entity_id')->on('catalog_product_entity')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('downloadable_sample', function(Blueprint $table)
		{
			$table->dropForeign('FK_DL_SAMPLE_PRD_ID_CAT_PRD_ENTT_ENTT_ID');
		});
	}

}
