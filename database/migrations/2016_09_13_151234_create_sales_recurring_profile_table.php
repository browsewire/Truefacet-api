<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesRecurringProfileTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_recurring_profile', function(Blueprint $table)
		{
			$table->increments('profile_id');
			$table->string('state', 20);
			$table->integer('customer_id')->unsigned()->nullable()->index('IDX_SALES_RECURRING_PROFILE_CUSTOMER_ID');
			$table->smallInteger('store_id')->unsigned()->nullable()->index('IDX_SALES_RECURRING_PROFILE_STORE_ID');
			$table->string('method_code', 32);
			$table->timestamps();
			$table->string('reference_id', 32)->nullable();
			$table->string('subscriber_name', 150)->nullable();
			$table->dateTime('start_datetime')->default('0000-00-00 00:00:00');
			$table->string('internal_reference_id', 42)->unique('UNQ_SALES_RECURRING_PROFILE_INTERNAL_REFERENCE_ID');
			$table->string('schedule_description');
			$table->smallInteger('suspension_threshold')->unsigned()->nullable();
			$table->smallInteger('bill_failed_later')->unsigned();
			$table->string('period_unit', 20);
			$table->smallInteger('period_frequency')->unsigned()->nullable();
			$table->smallInteger('period_max_cycles')->unsigned()->nullable();
			$table->decimal('billing_amount', 12, 4)->default(0.0000);
			$table->string('trial_period_unit', 20)->nullable();
			$table->smallInteger('trial_period_frequency')->unsigned()->nullable();
			$table->smallInteger('trial_period_max_cycles')->unsigned()->nullable();
			$table->text('trial_billing_amount', 65535)->nullable();
			$table->string('currency_code', 3);
			$table->decimal('shipping_amount', 12, 4)->nullable();
			$table->decimal('tax_amount', 12, 4)->nullable();
			$table->decimal('init_amount', 12, 4)->nullable();
			$table->smallInteger('init_may_fail')->unsigned();
			$table->text('order_info', 65535);
			$table->text('order_item_info', 65535);
			$table->text('billing_address_info', 65535);
			$table->text('shipping_address_info', 65535)->nullable();
			$table->text('profile_vendor_info', 65535)->nullable();
			$table->text('additional_info', 65535)->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sales_recurring_profile');
	}

}
