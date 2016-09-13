<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateUnbxdFieldConfTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('unbxd_field_conf', function(Blueprint $table)
		{
			$table->increments('id');
			$table->boolean('website_id');
			$table->string('field_name', 100)->default('');
			$table->string('datatype', 20)->default('');
			$table->boolean('autosuggest')->default(0);
			$table->string('featured_field', 100)->nullable();
			$table->boolean('multivalued')->default(0);
			$table->boolean('displayed')->default(1);
			$table->unique(['website_id','field_name'], 'website_id');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('unbxd_field_conf');
	}

}
