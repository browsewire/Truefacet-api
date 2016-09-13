<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCheckoutAgreementTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('checkout_agreement', function(Blueprint $table)
		{
			$table->increments('agreement_id');
			$table->string('name')->nullable();
			$table->text('content', 65535)->nullable();
			$table->string('content_height', 25)->nullable();
			$table->text('checkbox_text', 65535)->nullable();
			$table->smallInteger('is_active')->default(0);
			$table->smallInteger('is_html')->default(0);
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('checkout_agreement');
	}

}
