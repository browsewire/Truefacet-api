<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproAmazonDictionarySpecificTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_amazon_dictionary_specific', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('marketplace_id')->unsigned()->index('marketplace_id');
			$table->integer('specific_id')->unsigned()->index('specific_id');
			$table->integer('parent_specific_id')->unsigned()->nullable()->index('parent_specific_id');
			$table->string('xsd_hash')->index('xsd_hash');
			$table->string('title')->index('title');
			$table->string('xml_tag')->index('xml_tag');
			$table->string('xpath')->index('xpath');
			$table->boolean('type')->default(1)->index('type');
			$table->text('values', 65535)->nullable();
			$table->text('recommended_values', 65535)->nullable();
			$table->text('params', 65535)->nullable();
			$table->text('data_definition', 65535)->nullable();
			$table->boolean('min_occurs')->default(1)->index('min_occurs');
			$table->boolean('max_occurs')->default(1)->index('max_occurs');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_amazon_dictionary_specific');
	}

}
