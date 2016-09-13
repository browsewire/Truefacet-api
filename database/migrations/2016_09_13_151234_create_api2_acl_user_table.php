<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateApi2AclUserTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('api2_acl_user', function(Blueprint $table)
		{
			$table->integer('admin_id')->unsigned()->unique('UNQ_API2_ACL_USER_ADMIN_ID');
			$table->integer('role_id')->unsigned()->index('FK_API2_ACL_USER_ROLE_ID_API2_ACL_ROLE_ENTITY_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('api2_acl_user');
	}

}
