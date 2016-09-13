<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCatalogProductLinkAttributeDecimalTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('catalog_product_link_attribute_decimal', function(Blueprint $table)
		{
			$table->foreign('product_link_attribute_id', 'FK_AB2EFA9A14F7BCF1D5400056203D14B6')->references('product_link_attribute_id')->on('catalog_product_link_attribute')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('link_id', 'FK_CAT_PRD_LNK_ATTR_DEC_LNK_ID_CAT_PRD_LNK_LNK_ID')->references('link_id')->on('catalog_product_link')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('catalog_product_link_attribute_decimal', function(Blueprint $table)
		{
			$table->dropForeign('FK_AB2EFA9A14F7BCF1D5400056203D14B6');
			$table->dropForeign('FK_CAT_PRD_LNK_ATTR_DEC_LNK_ID_CAT_PRD_LNK_LNK_ID');
		});
	}

}
