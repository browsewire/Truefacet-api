<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ReviewEntitySummary
 */
class ReviewEntitySummary extends Model
{
    protected $table = 'review_entity_summary';

    protected $primaryKey = 'primary_id';

	public $timestamps = false;

    protected $fillable = [
        'entity_pk_value',
        'entity_type',
        'reviews_count',
        'rating_summary',
        'store_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getEntityPkValue() {
		return $this->entity_pk_value;
	}

	/**
	 * @return mixed
	 */
	public function getEntityType() {
		return $this->entity_type;
	}

	/**
	 * @return mixed
	 */
	public function getReviewsCount() {
		return $this->reviews_count;
	}

	/**
	 * @return mixed
	 */
	public function getRatingSummary() {
		return $this->rating_summary;
	}

	/**
	 * @return mixed
	 */
	public function getStoreId() {
		return $this->store_id;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setEntityPkValue($value) {
		$this->entity_pk_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEntityType($value) {
		$this->entity_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setReviewsCount($value) {
		$this->reviews_count = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRatingSummary($value) {
		$this->rating_summary = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStoreId($value) {
		$this->store_id = $value;
		return $this;
	}



}