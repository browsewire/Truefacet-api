<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateReviewTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('review', function(Blueprint $table)
		{
			$table->bigInteger('review_id', true)->unsigned();
			$table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
			$table->smallInteger('entity_id')->unsigned()->default(0)->index('IDX_REVIEW_ENTITY_ID');
			$table->integer('entity_pk_value')->unsigned()->default(0)->index('IDX_REVIEW_ENTITY_PK_VALUE');
			$table->smallInteger('status_id')->unsigned()->default(0)->index('IDX_REVIEW_STATUS_ID');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('review');
	}

}
