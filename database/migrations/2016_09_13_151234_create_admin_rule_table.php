<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateAdminRuleTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('admin_rule', function(Blueprint $table)
		{
			$table->increments('rule_id');
			$table->integer('role_id')->unsigned()->default(0);
			$table->string('resource_id');
			$table->string('privileges', 20)->nullable();
			$table->integer('assert_id')->unsigned()->default(0);
			$table->string('role_type', 1)->nullable();
			$table->string('permission', 10)->nullable();
			$table->index(['resource_id','role_id'], 'IDX_ADMIN_RULE_RESOURCE_ID_ROLE_ID');
			$table->index(['role_id','resource_id'], 'IDX_ADMIN_RULE_ROLE_ID_RESOURCE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('admin_rule');
	}

}
