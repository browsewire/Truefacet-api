<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ReviewDetail
 */
class ReviewDetail extends Model
{
    protected $table = 'review_detail';

    protected $primaryKey = 'detail_id';

	public $timestamps = false;

    protected $fillable = [
        'review_id',
        'store_id',
        'title',
        'detail',
        'nickname',
        'customer_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getReviewId() {
		return $this->review_id;
	}

	/**
	 * @return mixed
	 */
	public function getStoreId() {
		return $this->store_id;
	}

	/**
	 * @return mixed
	 */
	public function getTitle() {
		return $this->title;
	}

	/**
	 * @return mixed
	 */
	public function getDetail() {
		return $this->detail;
	}

	/**
	 * @return mixed
	 */
	public function getNickname() {
		return $this->nickname;
	}

	/**
	 * @return mixed
	 */
	public function getCustomerId() {
		return $this->customer_id;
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
	public function setStoreId($value) {
		$this->store_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTitle($value) {
		$this->title = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDetail($value) {
		$this->detail = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNickname($value) {
		$this->nickname = $value;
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



}