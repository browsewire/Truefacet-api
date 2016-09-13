<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateBrontoReminderRuleCouponTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('bronto_reminder_rule_coupon', function(Blueprint $table)
		{
			$table->integer('rule_id')->unsigned()->index('IDX_BRONTO_REMINDER_RULE_COUPON');
			$table->integer('coupon_id')->unsigned()->nullable();
			$table->integer('product_recommendation_id')->unsigned()->nullable();
			$table->string('unique_id');
			$table->integer('store_id')->unsigned();
			$table->integer('customer_id')->unsigned();
			$table->string('customer_email');
			$table->integer('quote_id')->unsigned()->default(0);
			$table->integer('wishlist_id')->unsigned()->default(0);
			$table->dateTime('associated_at');
			$table->smallInteger('emails_failed')->unsigned()->default(0);
			$table->boolean('is_active')->default(1);
			$table->primary(['rule_id','unique_id','store_id','customer_email']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('bronto_reminder_rule_coupon');
	}

}
