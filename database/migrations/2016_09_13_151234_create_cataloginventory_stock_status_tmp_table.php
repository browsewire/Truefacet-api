<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCataloginventoryStockStatusTmpTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('cataloginventory_stock_status_tmp', function(Blueprint $table)
		{
			$table->integer('product_id')->unsigned();
			$table->smallInteger('website_id')->unsigned()->index('IDX_CATALOGINVENTORY_STOCK_STATUS_TMP_WEBSITE_ID');
			$table->smallInteger('stock_id')->unsigned()->index('IDX_CATALOGINVENTORY_STOCK_STATUS_TMP_STOCK_ID');
			$table->decimal('qty', 12, 4)->default(0.0000);
			$table->smallInteger('stock_status')->unsigned();
			$table->primary(['product_id','website_id','stock_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('cataloginventory_stock_status_tmp');
	}

}
