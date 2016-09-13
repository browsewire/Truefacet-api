<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateReportViewedProductAggregatedMonthlyTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('report_viewed_product_aggregated_monthly', function(Blueprint $table)
		{
			$table->increments('id');
			$table->date('period')->nullable();
			$table->smallInteger('store_id')->unsigned()->nullable()->index('IDX_REPORT_VIEWED_PRODUCT_AGGREGATED_MONTHLY_STORE_ID');
			$table->integer('product_id')->unsigned()->nullable()->index('IDX_REPORT_VIEWED_PRODUCT_AGGREGATED_MONTHLY_PRODUCT_ID');
			$table->string('product_name')->nullable();
			$table->decimal('product_price', 12, 4)->default(0.0000);
			$table->integer('views_num')->default(0);
			$table->smallInteger('rating_pos')->unsigned()->default(0);
			$table->unique(['period','store_id','product_id'], 'UNQ_REPORT_VIEWED_PRD_AGGRED_MONTHLY_PERIOD_STORE_ID_PRD_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('report_viewed_product_aggregated_monthly');
	}

}
