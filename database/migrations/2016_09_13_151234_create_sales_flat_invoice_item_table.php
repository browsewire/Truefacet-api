<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesFlatInvoiceItemTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_flat_invoice_item', function(Blueprint $table)
		{
			$table->increments('entity_id');
			$table->integer('parent_id')->unsigned()->index('IDX_SALES_FLAT_INVOICE_ITEM_PARENT_ID');
			$table->decimal('base_price', 12, 4)->nullable();
			$table->decimal('base_weee_tax_row_disposition', 12, 4)->nullable();
			$table->decimal('weee_tax_applied_row_amount', 12, 4)->nullable();
			$table->decimal('base_weee_tax_applied_amount', 12, 4)->nullable();
			$table->decimal('tax_amount', 12, 4)->nullable();
			$table->decimal('base_row_total', 12, 4)->nullable();
			$table->decimal('discount_amount', 12, 4)->nullable();
			$table->decimal('row_total', 12, 4)->nullable();
			$table->decimal('weee_tax_row_disposition', 12, 4)->nullable();
			$table->decimal('base_discount_amount', 12, 4)->nullable();
			$table->decimal('base_weee_tax_disposition', 12, 4)->nullable();
			$table->decimal('price_incl_tax', 12, 4)->nullable();
			$table->decimal('weee_tax_applied_amount', 12, 4)->nullable();
			$table->decimal('base_tax_amount', 12, 4)->nullable();
			$table->decimal('base_price_incl_tax', 12, 4)->nullable();
			$table->decimal('qty', 12, 4)->nullable();
			$table->decimal('weee_tax_disposition', 12, 4)->nullable();
			$table->decimal('base_cost', 12, 4)->nullable();
			$table->decimal('base_weee_tax_applied_row_amnt', 12, 4)->nullable();
			$table->decimal('price', 12, 4)->nullable();
			$table->decimal('base_row_total_incl_tax', 12, 4)->nullable();
			$table->decimal('row_total_incl_tax', 12, 4)->nullable();
			$table->integer('product_id')->nullable();
			$table->integer('order_item_id')->nullable();
			$table->text('additional_data', 65535)->nullable();
			$table->text('description', 65535)->nullable();
			$table->text('weee_tax_applied', 65535)->nullable();
			$table->string('sku')->nullable();
			$table->string('name')->nullable();
			$table->integer('shipment_id')->nullable();
			$table->decimal('hidden_tax_amount', 12, 4)->nullable();
			$table->decimal('base_hidden_tax_amount', 12, 4)->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sales_flat_invoice_item');
	}

}
