<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproEbayTemplateShippingServiceTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_ebay_template_shipping_service', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('template_shipping_id')->unsigned()->index('template_shipping_id');
			$table->boolean('shipping_type')->default(0);
			$table->string('shipping_value');
			$table->boolean('cost_mode')->default(0);
			$table->string('cost_value');
			$table->string('cost_additional_value');
			$table->string('cost_surcharge_value');
			$table->text('locations', 65535);
			$table->boolean('priority')->default(0)->index('priority');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_ebay_template_shipping_service');
	}

}
