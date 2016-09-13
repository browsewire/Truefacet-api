<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateProductAlertStockTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('product_alert_stock', function(Blueprint $table)
		{
			$table->increments('alert_stock_id');
			$table->integer('customer_id')->unsigned()->default(0)->index('IDX_PRODUCT_ALERT_STOCK_CUSTOMER_ID');
			$table->integer('product_id')->unsigned()->default(0)->index('IDX_PRODUCT_ALERT_STOCK_PRODUCT_ID');
			$table->smallInteger('website_id')->unsigned()->default(0)->index('IDX_PRODUCT_ALERT_STOCK_WEBSITE_ID');
			$table->timestamp('add_date')->default(DB::raw('CURRENT_TIMESTAMP'));
			$table->dateTime('send_date')->nullable();
			$table->smallInteger('send_count')->unsigned()->default(0);
			$table->smallInteger('status')->unsigned()->default(0);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('product_alert_stock');
	}

}
