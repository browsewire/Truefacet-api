<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreatePaypalCertTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('paypal_cert', function(Blueprint $table)
		{
			$table->smallInteger('cert_id', true)->unsigned();
			$table->smallInteger('website_id')->unsigned()->default(0)->index('IDX_PAYPAL_CERT_WEBSITE_ID');
			$table->text('content', 65535)->nullable();
			$table->dateTime('updated_at')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('paypal_cert');
	}

}
