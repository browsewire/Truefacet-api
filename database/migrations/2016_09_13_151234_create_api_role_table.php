<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateApiRoleTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('api_role', function(Blueprint $table)
		{
			$table->increments('role_id');
			$table->integer('parent_id')->unsigned()->default(0);
			$table->smallInteger('tree_level')->unsigned()->default(0)->index('IDX_API_ROLE_TREE_LEVEL');
			$table->smallInteger('sort_order')->unsigned()->default(0);
			$table->string('role_type', 1)->default('0');
			$table->integer('user_id')->unsigned()->default(0);
			$table->string('role_name', 50)->nullable();
			$table->index(['parent_id','sort_order'], 'IDX_API_ROLE_PARENT_ID_SORT_ORDER');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('api_role');
	}

}
