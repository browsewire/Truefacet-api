<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToApiRuleTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('api_rule', function(Blueprint $table)
		{
			$table->foreign('role_id', 'FK_API_RULE_ROLE_ID_API_ROLE_ROLE_ID')->references('role_id')->on('api_role')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('api_rule', function(Blueprint $table)
		{
			$table->dropForeign('FK_API_RULE_ROLE_ID_API_ROLE_ROLE_ID');
		});
	}

}
