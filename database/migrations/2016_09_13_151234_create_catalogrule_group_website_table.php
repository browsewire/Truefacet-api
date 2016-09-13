<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogruleGroupWebsiteTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalogrule_group_website', function(Blueprint $table)
		{
			$table->integer('rule_id')->unsigned()->default(0)->index('IDX_CATALOGRULE_GROUP_WEBSITE_RULE_ID');
			$table->smallInteger('customer_group_id')->unsigned()->default(0)->index('IDX_CATALOGRULE_GROUP_WEBSITE_CUSTOMER_GROUP_ID');
			$table->smallInteger('website_id')->unsigned()->default(0)->index('IDX_CATALOGRULE_GROUP_WEBSITE_WEBSITE_ID');
			$table->primary(['rule_id','customer_group_id','website_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalogrule_group_website');
	}

}
