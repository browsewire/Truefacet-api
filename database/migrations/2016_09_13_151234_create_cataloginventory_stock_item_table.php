<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCataloginventoryStockItemTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('cataloginventory_stock_item', function(Blueprint $table)
		{
			$table->increments('item_id');
			$table->integer('product_id')->unsigned()->default(0)->index('IDX_CATALOGINVENTORY_STOCK_ITEM_PRODUCT_ID');
			$table->smallInteger('stock_id')->unsigned()->default(0)->index('IDX_CATALOGINVENTORY_STOCK_ITEM_STOCK_ID');
			$table->decimal('qty', 12, 4)->default(0.0000);
			$table->decimal('min_qty', 12, 4)->default(0.0000);
			$table->smallInteger('use_config_min_qty')->unsigned()->default(1);
			$table->smallInteger('is_qty_decimal')->unsigned()->default(0);
			$table->smallInteger('backorders')->unsigned()->default(0);
			$table->smallInteger('use_config_backorders')->unsigned()->default(1);
			$table->decimal('min_sale_qty', 12, 4)->default(1.0000);
			$table->smallInteger('use_config_min_sale_qty')->unsigned()->default(1);
			$table->decimal('max_sale_qty', 12, 4)->default(0.0000);
			$table->smallInteger('use_config_max_sale_qty')->unsigned()->default(1);
			$table->smallInteger('is_in_stock')->unsigned()->default(0);
			$table->dateTime('low_stock_date')->nullable();
			$table->decimal('notify_stock_qty', 12, 4)->nullable();
			$table->smallInteger('use_config_notify_stock_qty')->unsigned()->default(1);
			$table->smallInteger('manage_stock')->unsigned()->default(0);
			$table->smallInteger('use_config_manage_stock')->unsigned()->default(1);
			$table->smallInteger('stock_status_changed_auto')->unsigned()->default(0);
			$table->smallInteger('use_config_qty_increments')->unsigned()->default(1);
			$table->decimal('qty_increments', 12, 4)->default(0.0000);
			$table->smallInteger('use_config_enable_qty_inc')->unsigned()->default(1);
			$table->smallInteger('enable_qty_increments')->unsigned()->default(0);
			$table->smallInteger('is_decimal_divided')->unsigned()->default(0);
			$table->unique(['product_id','stock_id'], 'UNQ_CATALOGINVENTORY_STOCK_ITEM_PRODUCT_ID_STOCK_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('cataloginventory_stock_item');
	}

}
