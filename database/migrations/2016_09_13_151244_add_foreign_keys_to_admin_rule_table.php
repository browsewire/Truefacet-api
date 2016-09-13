<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToAdminRuleTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('admin_rule', function(Blueprint $table)
		{
			$table->foreign('role_id', 'FK_ADMIN_RULE_ROLE_ID_ADMIN_ROLE_ROLE_ID')->references('role_id')->on('admin_role')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('admin_rule', function(Blueprint $table)
		{
			$table->dropForeign('FK_ADMIN_RULE_ROLE_ID_ADMIN_ROLE_ROLE_ID');
		});
	}

}
