<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCatalogruleWebsiteTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('catalogrule_website', function(Blueprint $table)
		{
			$table->integer('rule_id')->unsigned()->index('IDX_CATALOGRULE_WEBSITE_RULE_ID');
			$table->smallInteger('website_id')->unsigned()->index('IDX_CATALOGRULE_WEBSITE_WEBSITE_ID');
			$table->primary(['rule_id','website_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('catalogrule_website');
	}

}
