<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateProductAlertPriceTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('product_alert_price', function(Blueprint $table)
		{
			$table->increments('alert_price_id');
			$table->integer('customer_id')->unsigned()->default(0)->index('IDX_PRODUCT_ALERT_PRICE_CUSTOMER_ID');
			$table->integer('product_id')->unsigned()->default(0)->index('IDX_PRODUCT_ALERT_PRICE_PRODUCT_ID');
			$table->decimal('price', 12, 4)->default(0.0000);
			$table->smallInteger('website_id')->unsigned()->default(0)->index('IDX_PRODUCT_ALERT_PRICE_WEBSITE_ID');
			$table->timestamp('add_date')->default(DB::raw('CURRENT_TIMESTAMP'));
			$table->dateTime('last_send_date')->nullable();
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
		Schema::drop('product_alert_price');
	}

}
