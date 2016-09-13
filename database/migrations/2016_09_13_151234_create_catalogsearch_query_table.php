<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogsearchQueryTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalogsearch_query', function(Blueprint $table)
		{
			$table->increments('query_id');
			$table->string('query_text')->nullable();
			$table->integer('num_results')->unsigned()->default(0);
			$table->integer('popularity')->unsigned()->default(0);
			$table->string('redirect')->nullable();
			$table->string('synonym_for')->nullable();
			$table->smallInteger('store_id')->unsigned()->default(0)->index('IDX_CATALOGSEARCH_QUERY_STORE_ID');
			$table->smallInteger('display_in_terms')->default(1);
			$table->smallInteger('is_active')->nullable()->default(1);
			$table->smallInteger('is_processed')->nullable()->default(0);
			$table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP'));
			$table->index(['query_text','store_id','popularity'], 'IDX_CATALOGSEARCH_QUERY_QUERY_TEXT_STORE_ID_POPULARITY');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalogsearch_query');
	}

}
