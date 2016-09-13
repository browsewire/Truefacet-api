<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateTagRelationTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('tag_relation', function(Blueprint $table)
		{
			$table->increments('tag_relation_id');
			$table->integer('tag_id')->unsigned()->default(0)->index('IDX_TAG_RELATION_TAG_ID');
			$table->integer('customer_id')->unsigned()->nullable()->index('IDX_TAG_RELATION_CUSTOMER_ID');
			$table->integer('product_id')->unsigned()->default(0)->index('IDX_TAG_RELATION_PRODUCT_ID');
			$table->smallInteger('store_id')->unsigned()->default(1)->index('IDX_TAG_RELATION_STORE_ID');
			$table->smallInteger('active')->unsigned()->default(1);
			$table->dateTime('created_at')->nullable();
			$table->unique(['tag_id','customer_id','product_id','store_id'], 'UNQ_TAG_RELATION_TAG_ID_CUSTOMER_ID_PRODUCT_ID_STORE_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('tag_relation');
	}

}
