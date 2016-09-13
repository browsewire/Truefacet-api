<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCustomerpartnerEntityTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('customerpartner_entity', function(Blueprint $table)
		{
			$table->increments('entity_id');
			$table->smallInteger('entity_type_id')->unsigned()->default(0)->index('IDX_ENTITY_TYPE');
			$table->smallInteger('attribute_set_id')->unsigned()->default(0);
			$table->smallInteger('website_id')->unsigned()->nullable()->index('FK_CUSTOMERPARTNER_WEBSITE');
			$table->string('email')->default('');
			$table->smallInteger('group_id')->unsigned()->default(0);
			$table->string('increment_id', 50)->default('');
			$table->integer('parent_id')->unsigned()->default(0);
			$table->smallInteger('store_id')->unsigned()->nullable()->default(0)->index('FK_CUSTOMERPARTNER_ENTITY_STORE');
			$table->timestamps();
			$table->boolean('is_active')->default(1);
			$table->index(['email','website_id'], 'IDX_AUTH');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('customerpartner_entity');
	}

}
