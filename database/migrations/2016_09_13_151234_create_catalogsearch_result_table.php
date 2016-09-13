<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogsearchResultTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalogsearch_result', function(Blueprint $table)
		{
			$table->integer('query_id')->unsigned()->index('IDX_CATALOGSEARCH_RESULT_QUERY_ID');
			$table->integer('product_id')->unsigned()->index('IDX_CATALOGSEARCH_RESULT_PRODUCT_ID');
			$table->decimal('relevance', 20, 4)->default(0.0000);
			$table->primary(['query_id','product_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalogsearch_result');
	}

}
