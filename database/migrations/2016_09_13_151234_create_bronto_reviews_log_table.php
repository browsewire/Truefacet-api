<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateBrontoReviewsLogTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('bronto_reviews_log', function(Blueprint $table)
		{
			$table->increments('log_id');
			$table->integer('order_id')->unsigned();
			$table->string('order_increment_id');
			$table->integer('post_id')->unsigned()->nullable();
			$table->string('post_name', 50);
			$table->integer('product_id')->unsigned()->nullable();
			$table->string('product_name')->nullable();
			$table->integer('store_id')->unsigned()->index('IDX_BRONTO_POSTPURCHASE_STOREID');
			$table->string('delivery_id', 36)->nullable();
			$table->string('customer_email')->index('IDX_BRONTO_POSTPURCHASE_EMAIL');
			$table->string('message_id', 36)->nullable();
			$table->string('message_name', 64)->nullable();
			$table->dateTime('delivery_date')->nullable()->index('IDX_BRONTO_POSTPURCHASE_DATE');
			$table->smallInteger('cancelled')->nullable()->default(0)->index('IDX_BRONTO_POSTPURCHASE_CANCELED');
			$table->text('fields', 65535)->nullable();
			$table->index(['store_id','customer_email','cancelled'], 'IDX_BRONTO_POSTPURCHASE_STORECANEMAIL');
			$table->index(['order_id','delivery_id'], 'IDX_BRONTO_POSTPURCHASE_ORDERDELIVERY');
			$table->index(['post_id','cancelled'], 'IDX_BRONTO_POSTPURCHASE_POSTCAN');
			$table->index(['order_id','post_id'], 'IDX_BRONTO_POSTPURCHASE_ORDERPOST');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('bronto_reviews_log');
	}

}
