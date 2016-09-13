<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayTemplateSynchronizationTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_template_synchronization', function(Blueprint $table)
		{
			$table->integer('template_synchronization_id')->unsigned()->primary();
			$table->boolean('is_custom_template')->default(1)->index('is_custom_template');
			$table->boolean('list_mode');
			$table->boolean('list_status_enabled');
			$table->boolean('list_is_in_stock');
			$table->boolean('list_qty');
			$table->integer('list_qty_value')->unsigned();
			$table->integer('list_qty_value_max')->unsigned();
			$table->boolean('revise_update_qty');
			$table->boolean('revise_update_qty_max_applied_value_mode');
			$table->integer('revise_update_qty_max_applied_value')->unsigned()->nullable();
			$table->boolean('revise_update_price');
			$table->boolean('revise_update_title');
			$table->boolean('revise_update_sub_title');
			$table->boolean('revise_update_description');
			$table->boolean('revise_update_images');
			$table->boolean('revise_change_category_template');
			$table->boolean('revise_change_payment_template');
			$table->boolean('revise_change_return_template');
			$table->boolean('revise_change_shipping_template');
			$table->boolean('revise_change_description_template');
			$table->boolean('relist_mode');
			$table->boolean('relist_filter_user_lock');
			$table->boolean('relist_send_data');
			$table->boolean('relist_status_enabled');
			$table->boolean('relist_is_in_stock');
			$table->boolean('relist_qty');
			$table->integer('relist_qty_value')->unsigned();
			$table->integer('relist_qty_value_max')->unsigned();
			$table->boolean('stop_status_disabled');
			$table->boolean('stop_out_off_stock');
			$table->boolean('stop_qty');
			$table->integer('stop_qty_value')->unsigned();
			$table->integer('stop_qty_value_max')->unsigned();
			$table->boolean('schedule_mode');
			$table->text('schedule_interval_settings', 65535)->nullable();
			$table->text('schedule_week_settings', 65535)->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_ebay_template_synchronization');
	}

}
