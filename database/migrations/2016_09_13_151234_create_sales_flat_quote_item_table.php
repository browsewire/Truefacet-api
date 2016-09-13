<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesFlatQuoteItemTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('sales_flat_quote_item', function(Blueprint $table)
		{
			$table->increments('item_id');
			$table->integer('quote_id')->unsigned()->index('IDX_SALES_FLAT_QUOTE_ITEM_QUOTE_ID');
			$table->timestamps();
			$table->integer('product_id')->unsigned()->nullable()->index('IDX_SALES_FLAT_QUOTE_ITEM_PRODUCT_ID');
			$table->smallInteger('store_id')->unsigned()->nullable()->index('IDX_SALES_FLAT_QUOTE_ITEM_STORE_ID');
			$table->integer('parent_item_id')->unsigned()->nullable()->index('IDX_SALES_FLAT_QUOTE_ITEM_PARENT_ITEM_ID');
			$table->smallInteger('is_virtual')->unsigned()->nullable();
			$table->string('sku')->nullable();
			$table->string('name')->nullable();
			$table->text('description', 65535)->nullable();
			$table->text('applied_rule_ids', 65535)->nullable();
			$table->text('additional_data', 65535)->nullable();
			$table->smallInteger('free_shipping')->unsigned();
			$table->smallInteger('is_qty_decimal')->unsigned()->nullable();
			$table->smallInteger('no_discount')->unsigned()->nullable()->default(0);
			$table->decimal('weight', 12, 4)->nullable()->default(0.0000);
			$table->decimal('qty', 12, 4)->default(0.0000);
			$table->decimal('price', 12, 4)->default(0.0000);
			$table->decimal('base_price', 12, 4)->default(0.0000);
			$table->decimal('custom_price', 12, 4)->nullable();
			$table->decimal('discount_percent', 12, 4)->nullable()->default(0.0000);
			$table->decimal('discount_amount', 12, 4)->nullable()->default(0.0000);
			$table->decimal('base_discount_amount', 12, 4)->nullable()->default(0.0000);
			$table->decimal('tax_percent', 12, 4)->nullable()->default(0.0000);
			$table->decimal('tax_amount', 12, 4)->nullable()->default(0.0000);
			$table->decimal('base_tax_amount', 12, 4)->nullable()->default(0.0000);
			$table->decimal('row_total', 12, 4)->default(0.0000);
			$table->decimal('base_row_total', 12, 4)->default(0.0000);
			$table->decimal('row_total_with_discount', 12, 4)->nullable()->default(0.0000);
			$table->decimal('row_weight', 12, 4)->nullable()->default(0.0000);
			$table->string('product_type')->nullable();
			$table->decimal('base_tax_before_discount', 12, 4)->nullable();
			$table->decimal('tax_before_discount', 12, 4)->nullable();
			$table->decimal('original_custom_price', 12, 4)->nullable();
			$table->integer('gift_message_id')->nullable();
			$table->text('weee_tax_applied', 65535)->nullable();
			$table->decimal('weee_tax_applied_amount', 12, 4)->nullable();
			$table->decimal('weee_tax_applied_row_amount', 12, 4)->nullable();
			$table->decimal('base_weee_tax_applied_amount', 12, 4)->nullable();
			$table->decimal('base_weee_tax_applied_row_amnt', 12, 4)->nullable();
			$table->decimal('weee_tax_disposition', 12, 4)->nullable();
			$table->decimal('weee_tax_row_disposition', 12, 4)->nullable();
			$table->decimal('base_weee_tax_disposition', 12, 4)->nullable();
			$table->decimal('base_weee_tax_row_disposition', 12, 4)->nullable();
			$table->string('redirect_url')->nullable();
			$table->decimal('base_cost', 12, 4)->nullable();
			$table->decimal('price_incl_tax', 12, 4)->nullable();
			$table->decimal('base_price_incl_tax', 12, 4)->nullable();
			$table->decimal('row_total_incl_tax', 12, 4)->nullable();
			$table->decimal('base_row_total_incl_tax', 12, 4)->nullable();
			$table->decimal('hidden_tax_amount', 12, 4)->nullable();
			$table->decimal('base_hidden_tax_amount', 12, 4)->nullable();
			$table->decimal('rewardpoints_gathered', 12, 4)->nullable()->default(0.0000);
			$table->decimal('rewardpoints_used', 12, 4)->nullable()->default(0.0000);
			$table->string('rewardpoints_catalog_rule_text')->nullable();
			$table->decimal('rewardpoints_gathered_float', 12, 4)->nullable()->default(0.0000);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('sales_flat_quote_item');
	}

}
