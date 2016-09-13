<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateBrontoEmailTemplateTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('bronto_email_template', function(Blueprint $table)
		{
			$table->integer('core_template_id')->unsigned()->primary();
			$table->string('template_send_type')->default('magento');
			$table->text('orig_template_text', 65535)->nullable();
			$table->string('bronto_message_id', 36)->nullable();
			$table->string('bronto_message_name')->nullable();
			$table->smallInteger('bronto_message_approved')->unsigned()->default(1);
			$table->integer('store_id')->default(1)->index('IDX_BRONTO_STORE_ID');
			$table->integer('sales_rule')->nullable();
			$table->integer('product_recommendation')->unsigned()->nullable();
			$table->integer('send_flags')->unsigned()->nullable();
			$table->string('inline_css')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('bronto_email_template');
	}

}
