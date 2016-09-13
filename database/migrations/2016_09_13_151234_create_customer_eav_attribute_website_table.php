<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCustomerEavAttributeWebsiteTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('customer_eav_attribute_website', function(Blueprint $table)
		{
			$table->smallInteger('attribute_id')->unsigned();
			$table->smallInteger('website_id')->unsigned()->index('IDX_CUSTOMER_EAV_ATTRIBUTE_WEBSITE_WEBSITE_ID');
			$table->smallInteger('is_visible')->unsigned()->nullable();
			$table->smallInteger('is_required')->unsigned()->nullable();
			$table->text('default_value', 65535)->nullable();
			$table->smallInteger('multiline_count')->unsigned()->nullable();
			$table->primary(['attribute_id','website_id']);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('customer_eav_attribute_website');
	}

}
