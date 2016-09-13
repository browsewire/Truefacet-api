<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCatalogProductOptionTypeTitleTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('catalog_product_option_type_title', function(Blueprint $table)
		{
			$table->foreign('option_type_id', 'FK_C085B9CF2C2A302E8043FDEA1937D6A2')->references('option_type_id')->on('catalog_product_option_type_value')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('store_id', 'FK_CAT_PRD_OPT_TYPE_TTL_STORE_ID_CORE_STORE_STORE_ID')->references('store_id')->on('core_store')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('catalog_product_option_type_title', function(Blueprint $table)
		{
			$table->dropForeign('FK_C085B9CF2C2A302E8043FDEA1937D6A2');
			$table->dropForeign('FK_CAT_PRD_OPT_TYPE_TTL_STORE_ID_CORE_STORE_STORE_ID');
		});
	}

}
