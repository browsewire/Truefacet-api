<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCustomerpartnerEntityUserdataTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('customerpartner_entity_userdata', function(Blueprint $table)
		{
			$table->smallInteger('autoid', true);
			$table->string('firstname');
			$table->string('lastname');
			$table->smallInteger('wantpartner');
			$table->string('partnerstatus')->default('Deafult User');
			$table->string('email');
			$table->integer('mageuserid');
			$table->string('twitterid');
			$table->string('facebookid');
			$table->text('bannerpic', 65535);
			$table->string('logopic');
			$table->string('complocality');
			$table->string('countrypic');
			$table->string('compname');
			$table->text('compdesi', 65535);
			$table->text('compdesihtml', 65535);
			$table->string('backgroundth');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('customerpartner_entity_userdata');
	}

}
