<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesFlatInvoiceCommentTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_flat_invoice_comment', function(Blueprint $table)
		{
			$table->increments('entity_id');
			$table->integer('parent_id')->unsigned()->index('IDX_SALES_FLAT_INVOICE_COMMENT_PARENT_ID');
			$table->smallInteger('is_customer_notified')->unsigned()->nullable();
			$table->smallInteger('is_visible_on_front')->unsigned();
			$table->text('comment', 65535)->nullable();
			$table->dateTime('created_at')->nullable()->index('IDX_SALES_FLAT_INVOICE_COMMENT_CREATED_AT');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sales_flat_invoice_comment');
	}

}
