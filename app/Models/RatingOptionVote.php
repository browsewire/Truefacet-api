<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class RatingOptionVote
 */
class RatingOptionVote extends Model
{
    protected $table = 'rating_option_vote';

    protected $primaryKey = 'vote_id';

	public $timestamps = false;

    protected $fillable = [
        'option_id',
        'remote_ip',
        'remote_ip_long',
        'customer_id',
        'entity_pk_value',
        'rating_id',
        'review_id',
        'percent',
        'value'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getOptionId() {
		return $this->option_id;
	}

	/**
	 * @return mixed
	 */
	public function getRemoteIp() {
		return $this->remote_ip;
	}

	/**
	 * @return mixed
	 */
	public function getRemoteIpLong() {
		return $this->remote_ip_long;
	}

	/**
	 * @return mixed
	 */
	public function getCustomerId() {
		return $this->customer_id;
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
	public function getRatingId() {
		return $this->rating_id;
	}

	/**
	 * @return mixed
	 */
	public function getReviewId() {
		return $this->review_id;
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
	public function getValue() {
		return $this->value;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setOptionId($value) {
		$this->option_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRemoteIp($value) {
		$this->remote_ip = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRemoteIpLong($value) {
		$this->remote_ip_long = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomerId($value) {
		$this->customer_id = $value;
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
	public function setRatingId($value) {
		$this->rating_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setReviewId($value) {
		$this->review_id = $value;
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
	public function setValue($value) {
		$this->value = $value;
		return $this;
	}



}