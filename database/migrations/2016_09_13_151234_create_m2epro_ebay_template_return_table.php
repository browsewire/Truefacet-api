<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayTemplateReturnTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_template_return', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('marketplace_id')->unsigned()->index('marketplace_id');
			$table->string('title')->index('title');
			$table->boolean('is_custom_template')->default(1)->index('is_custom_template');
			$table->string('accepted');
			$table->string('option');
			$table->string('within');
			$table->string('shipping_cost');
			$table->string('restocking_fee');
			$table->text('description', 65535);
			$table->dateTime('update_date')->nullable();
			$table->dateTime('create_date')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_ebay_template_return');
	}

}
