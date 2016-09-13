<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateShippingTablerateTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('shipping_tablerate', function(Blueprint $table)
		{
			$table->increments('pk');
			$table->integer('website_id')->default(0);
			$table->string('dest_country_id', 4)->default('0');
			$table->integer('dest_region_id')->default(0);
			$table->string('dest_zip', 10)->default('*');
			$table->string('condition_name', 20);
			$table->decimal('condition_value', 12, 4)->default(0.0000);
			$table->decimal('price', 12, 4)->default(0.0000);
			$table->decimal('cost', 12, 4)->default(0.0000);
			$table->unique(['website_id','dest_country_id','dest_region_id','dest_zip','condition_name','condition_value'], 'D60821CDB2AFACEE1566CFC02D0D4CAA');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('shipping_tablerate');
	}

}
