<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogsearchFulltextTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalogsearch_fulltext', function(Blueprint $table)
		{
			$table->integer('product_id')->unsigned();
			$table->smallInteger('store_id')->unsigned();
			$table->text('data_index')->nullable()->index('FTI_CATALOGSEARCH_FULLTEXT_DATA_INDEX');
			$table->increments('fulltext_id');
			$table->unique(['product_id','store_id'], 'UNQ_CATALOGSEARCH_FULLTEXT_PRODUCT_ID_STORE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalogsearch_fulltext');
	}

}
