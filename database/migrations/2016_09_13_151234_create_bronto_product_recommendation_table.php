<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateBrontoProductRecommendationTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('bronto_product_recommendation', function(Blueprint $table)
		{
			$table->integer('entity_id', true);
			$table->string('name')->index('IDX_BRONTO_PRODUCT_NAME');
			$table->string('content_type', 30)->default('api')->index('IDX_BRONTO_PRODUCT_TYPE');
			$table->string('tag_id', 50)->nullable();
			$table->integer('store_id')->default(1)->index('IDX_BRONTO_PRODUCT_STOREID');
			$table->text('tag_content', 65535)->nullable();
			$table->smallInteger('number_of_items')->default(5);
			$table->string('primary_source', 20)->default('related')->index('IDX_BRONTO_PRODUCT_PRIMARY');
			$table->string('secondary_source', 20)->default('bestseller')->index('IDX_BRONTO_PRODUCT_SECONDARY');
			$table->string('fallback_source', 20)->default('')->index('IDX_BRONTO_PRODUCT_FALLBACK');
			$table->string('exclusion_source', 20)->default('custom')->index('IDX_BRONTO_PRODUCT_EXCLUSION');
			$table->string('manual_primary_source')->nullable();
			$table->string('manual_secondary_source')->nullable();
			$table->string('manual_fallback_source')->nullable();
			$table->text('manual_exclusion_source', 65535)->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('bronto_product_recommendation');
	}

}
