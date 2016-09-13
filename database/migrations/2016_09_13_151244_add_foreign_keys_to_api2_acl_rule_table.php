<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToApi2AclRuleTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('api2_acl_rule', function(Blueprint $table)
		{
			$table->foreign('role_id', 'FK_API2_ACL_RULE_ROLE_ID_API2_ACL_ROLE_ENTITY_ID')->references('entity_id')->on('api2_acl_role')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('api2_acl_rule', function(Blueprint $table)
		{
			$table->dropForeign('FK_API2_ACL_RULE_ROLE_ID_API2_ACL_ROLE_ENTITY_ID');
		});
	}

}
