<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateBrontoReviewsPostPurchaseTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('bronto_reviews_post_purchase', function(Blueprint $table)
		{
			$table->increments('entity_id');
			$table->smallInteger('active')->unsigned()->default(0);
			$table->integer('product_id')->unsigned()->index('IDX_BRONTO_MAGENTO_ALLPRODUCTS');
			$table->string('post_type', 30)->default('reorder');
			$table->integer('store_id')->unsigned()->default(0);
			$table->string('message', 36)->nullable();
			$table->integer('send_limit')->nullable();
			$table->smallInteger('multiply_by_qty')->unsigned()->nullable();
			$table->integer('adjustment')->nullable();
			$table->text('content', 65535)->nullable();
			$table->integer('period')->unsigned()->nullable();
			$table->string('period_type', 20)->nullable()->default('daily');
			$table->index(['product_id','store_id','active'], 'IDX_BRONTO_MAGENTO_ACTIVEPRODUCTS');
			$table->index(['product_id','store_id','post_type'], 'IDX_BRONTO_MAGENTO_SCOPEDPRODUCTS');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('bronto_reviews_post_purchase');
	}

}
