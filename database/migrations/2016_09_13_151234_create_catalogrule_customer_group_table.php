<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogruleCustomerGroupTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalogrule_customer_group', function(Blueprint $table)
		{
			$table->integer('rule_id')->unsigned()->index('IDX_CATALOGRULE_CUSTOMER_GROUP_RULE_ID');
			$table->smallInteger('customer_group_id')->unsigned()->index('IDX_CATALOGRULE_CUSTOMER_GROUP_CUSTOMER_GROUP_ID');
			$table->primary(['rule_id','customer_group_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalogrule_customer_group');
	}

}
