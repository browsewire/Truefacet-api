<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateReportComparedProductIndexTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('report_compared_product_index', function(Blueprint $table)
		{
			$table->bigInteger('index_id', true)->unsigned();
			$table->integer('visitor_id')->unsigned()->nullable();
			$table->integer('customer_id')->unsigned()->nullable();
			$table->integer('product_id')->unsigned()->index('IDX_REPORT_COMPARED_PRODUCT_INDEX_PRODUCT_ID');
			$table->smallInteger('store_id')->unsigned()->nullable()->index('IDX_REPORT_COMPARED_PRODUCT_INDEX_STORE_ID');
			$table->timestamp('added_at')->default(DB::raw('CURRENT_TIMESTAMP'))->index('IDX_REPORT_COMPARED_PRODUCT_INDEX_ADDED_AT');
			$table->unique(['visitor_id','product_id'], 'UNQ_REPORT_COMPARED_PRODUCT_INDEX_VISITOR_ID_PRODUCT_ID');
			$table->unique(['customer_id','product_id'], 'UNQ_REPORT_COMPARED_PRODUCT_INDEX_CUSTOMER_ID_PRODUCT_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('report_compared_product_index');
	}

}
