<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateM2eproAmazonDictionaryCategoryTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('m2epro_amazon_dictionary_category', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('category_id')->unsigned()->index('category_id');
			$table->integer('marketplace_id')->unsigned()->index('marketplace_id');
			$table->integer('parent_category_id')->unsigned()->nullable()->index('parent_category_id');
			$table->string('node_hash')->index('node_hash');
			$table->string('xsd_hash')->index('xsd_hash');
			$table->string('title')->index('title');
			$table->string('path')->index('path');
			$table->text('item_types', 65535)->nullable();
			$table->decimal('browsenode_id', 20, 0)->unsigned()->index('browsenode_id');
			$table->boolean('is_listable')->default(0)->index('is_listable');
			$table->integer('sorder')->unsigned()->index('sorder');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('m2epro_amazon_dictionary_category');
	}

}
