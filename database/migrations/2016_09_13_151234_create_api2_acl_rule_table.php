<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateApi2AclRuleTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('api2_acl_rule', function(Blueprint $table)
		{
			$table->increments('entity_id');
			$table->integer('role_id')->unsigned();
			$table->string('resource_id');
			$table->string('privilege', 20)->nullable();
			$table->unique(['role_id','resource_id','privilege'], 'UNQ_API2_ACL_RULE_ROLE_ID_RESOURCE_ID_PRIVILEGE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('api2_acl_rule');
	}

}
