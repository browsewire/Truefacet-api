<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesFlatQuoteAddressItemTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_flat_quote_address_item', function(Blueprint $table)
		{
			$table->increments('address_item_id');
			$table->integer('parent_item_id')->unsigned()->nullable()->index('IDX_SALES_FLAT_QUOTE_ADDRESS_ITEM_PARENT_ITEM_ID');
			$table->integer('quote_address_id')->unsigned()->index('IDX_SALES_FLAT_QUOTE_ADDRESS_ITEM_QUOTE_ADDRESS_ID');
			$table->integer('quote_item_id')->unsigned()->index('IDX_SALES_FLAT_QUOTE_ADDRESS_ITEM_QUOTE_ITEM_ID');
			$table->timestamps();
			$table->text('applied_rule_ids', 65535)->nullable();
			$table->text('additional_data', 65535)->nullable();
			$table->decimal('weight', 12, 4)->nullable()->default(0.0000);
			$table->decimal('qty', 12, 4)->default(0.0000);
			$table->decimal('discount_amount', 12, 4)->nullable()->default(0.0000);
			$table->decimal('tax_amount', 12, 4)->nullable()->default(0.0000);
			$table->decimal('row_total', 12, 4)->default(0.0000);
			$table->decimal('base_row_total', 12, 4)->default(0.0000);
			$table->decimal('row_total_with_discount', 12, 4)->nullable()->default(0.0000);
			$table->decimal('base_discount_amount', 12, 4)->nullable()->default(0.0000);
			$table->decimal('base_tax_amount', 12, 4)->nullable()->default(0.0000);
			$table->decimal('row_weight', 12, 4)->nullable()->default(0.0000);
			$table->integer('gift_message_id')->nullable();
			$table->decimal('base_cost', 12, 4)->nullable();
			$table->integer('product_id')->unsigned()->nullable();
			$table->integer('super_product_id')->unsigned()->nullable();
			$table->integer('parent_product_id')->unsigned()->nullable();
			$table->string('sku')->nullable();
			$table->string('image')->nullable();
			$table->string('name')->nullable();
			$table->text('description', 65535)->nullable();
			$table->integer('free_shipping')->unsigned()->nullable();
			$table->integer('is_qty_decimal')->unsigned()->nullable();
			$table->decimal('price', 12, 4)->nullable();
			$table->decimal('discount_percent', 12, 4)->nullable();
			$table->integer('no_discount')->unsigned()->nullable();
			$table->decimal('tax_percent', 12, 4)->nullable();
			$table->decimal('base_price', 12, 4)->nullable();
			$table->decimal('price_incl_tax', 12, 4)->nullable();
			$table->decimal('base_price_incl_tax', 12, 4)->nullable();
			$table->decimal('row_total_incl_tax', 12, 4)->nullable();
			$table->decimal('base_row_total_incl_tax', 12, 4)->nullable();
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
		Schema::drop('sales_flat_quote_address_item');
	}

}
