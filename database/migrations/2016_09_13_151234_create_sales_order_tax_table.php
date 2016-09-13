<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesOrderTaxTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_order_tax', function(Blueprint $table)
		{
			$table->increments('tax_id');
			$table->integer('order_id')->unsigned();
			$table->string('code')->nullable();
			$table->string('title')->nullable();
			$table->decimal('percent', 12, 4)->nullable();
			$table->decimal('amount', 12, 4)->nullable();
			$table->integer('priority');
			$table->integer('position');
			$table->decimal('base_amount', 12, 4)->nullable();
			$table->smallInteger('process');
			$table->decimal('base_real_amount', 12, 4)->nullable();
			$table->smallInteger('hidden')->unsigned();
			$table->index(['order_id','priority','position'], 'IDX_SALES_ORDER_TAX_ORDER_ID_PRIORITY_POSITION');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sales_order_tax');
	}

}
