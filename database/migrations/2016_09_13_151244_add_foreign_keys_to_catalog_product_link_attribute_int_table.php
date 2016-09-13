<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToCatalogProductLinkAttributeIntTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('catalog_product_link_attribute_int', function(Blueprint $table)
		{
			$table->foreign('link_id', 'FK_CAT_PRD_LNK_ATTR_INT_LNK_ID_CAT_PRD_LNK_LNK_ID')->references('link_id')->on('catalog_product_link')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('product_link_attribute_id', 'FK_D6D878F8BA2A4282F8DDED7E6E3DE35C')->references('product_link_attribute_id')->on('catalog_product_link_attribute')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('catalog_product_link_attribute_int', function(Blueprint $table)
		{
			$table->dropForeign('FK_CAT_PRD_LNK_ATTR_INT_LNK_ID_CAT_PRD_LNK_LNK_ID');
			$table->dropForeign('FK_D6D878F8BA2A4282F8DDED7E6E3DE35C');
		});
	}

}
