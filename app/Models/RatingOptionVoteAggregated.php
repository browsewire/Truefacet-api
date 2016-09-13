<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class RatingOptionVoteAggregated
 */
class RatingOptionVoteAggregated extends Model
{
    protected $table = 'rating_option_vote_aggregated';

    protected $primaryKey = 'primary_id';

	public $timestamps = false;

    protected $fillable = [
        'rating_id',
        'entity_pk_value',
        'vote_count',
        'vote_value_sum',
        'percent',
        'percent_approved',
        'store_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getRatingId() {
		return $this->rating_id;
	}

	/**
	 * @return mixed
	 */
	public function getEntityPkValue() {
		return $this->entity_pk_value;
	}

	/**
	 * @return mixed
	 */
	public function getVoteCount() {
		return $this->vote_count;
	}

	/**
	 * @return mixed
	 */
	public function getVoteValueSum() {
		return $this->vote_value_sum;
	}

	/**
	 * @return mixed
	 */
	public function getPercent() {
		return $this->percent;
	}

	/**
	 * @return mixed
	 */
	public function getPercentApproved() {
		return $this->percent_approved;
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
	public function setRatingId($value) {
		$this->rating_id = $value;
		return $this;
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
	public function setVoteCount($value) {
		$this->vote_count = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setVoteValueSum($value) {
		$this->vote_value_sum = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPercent($value) {
		$this->percent = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPercentApproved($value) {
		$this->percent_approved = $value;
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