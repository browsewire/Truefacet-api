<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateApi2AclAttributeTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('api2_acl_attribute', function(Blueprint $table)
		{
			$table->increments('entity_id');
			$table->string('user_type', 20)->index('IDX_API2_ACL_ATTRIBUTE_USER_TYPE');
			$table->string('resource_id');
			$table->string('operation', 20);
			$table->text('allowed_attributes', 65535)->nullable();
			$table->unique(['user_type','resource_id','operation'], 'UNQ_API2_ACL_ATTRIBUTE_USER_TYPE_RESOURCE_ID_OPERATION');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('api2_acl_attribute');
	}

}
