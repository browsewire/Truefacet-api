<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSalesruleWebsiteTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('salesrule_website', function(Blueprint $table)
		{
			$table->integer('rule_id')->unsigned()->index('IDX_SALESRULE_WEBSITE_RULE_ID');
			$table->smallInteger('website_id')->unsigned()->index('IDX_SALESRULE_WEBSITE_WEBSITE_ID');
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
		Schema::drop('salesrule_website');
	}

}
