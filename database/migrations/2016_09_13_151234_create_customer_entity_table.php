<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCustomerEntityTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('customer_entity', function(Blueprint $table)
		{
			$table->increments('entity_id');
			$table->smallInteger('entity_type_id')->unsigned()->default(0)->index('IDX_CUSTOMER_ENTITY_ENTITY_TYPE_ID');
			$table->smallInteger('attribute_set_id')->unsigned()->default(0);
			$table->smallInteger('website_id')->unsigned()->nullable()->index('IDX_CUSTOMER_ENTITY_WEBSITE_ID');
			$table->string('email')->nullable();
			$table->smallInteger('group_id')->unsigned()->default(0);
			$table->string('increment_id', 50)->nullable();
			$table->smallInteger('store_id')->unsigned()->nullable()->default(0)->index('IDX_CUSTOMER_ENTITY_STORE_ID');
			$table->timestamps();
			$table->smallInteger('is_active')->unsigned()->default(1);
			$table->smallInteger('disable_auto_group_change')->unsigned()->default(0);
			$table->index(['email','website_id'], 'IDX_CUSTOMER_ENTITY_EMAIL_WEBSITE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('customer_entity');
	}

}
