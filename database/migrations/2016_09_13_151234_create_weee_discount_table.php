<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateWeeeDiscountTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('weee_discount', function(Blueprint $table)
		{
			$table->integer('entity_id')->unsigned()->default(0)->index('IDX_WEEE_DISCOUNT_ENTITY_ID');
			$table->smallInteger('website_id')->unsigned()->default(0)->index('IDX_WEEE_DISCOUNT_WEBSITE_ID');
			$table->smallInteger('customer_group_id')->unsigned()->index('IDX_WEEE_DISCOUNT_CUSTOMER_GROUP_ID');
			$table->decimal('value', 12, 4)->default(0.0000);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('weee_discount');
	}

}
