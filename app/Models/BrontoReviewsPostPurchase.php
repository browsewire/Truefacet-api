<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class BrontoReviewsPostPurchase
 */
class BrontoReviewsPostPurchase extends Model
{
    protected $table = 'bronto_reviews_post_purchase';

    protected $primaryKey = 'entity_id';

	public $timestamps = false;

    protected $fillable = [
        'active',
        'product_id',
        'post_type',
        'store_id',
        'message',
        'send_limit',
        'multiply_by_qty',
        'adjustment',
        'content',
        'period',
        'period_type'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getActive() {
		return $this->active;
	}

	/**
	 * @return mixed
	 */
	public function getProductId() {
		return $this->product_id;
	}

	/**
	 * @return mixed
	 */
	public function getPostType() {
		return $this->post_type;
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
	public function getMessage() {
		return $this->message;
	}

	/**
	 * @return mixed
	 */
	public function getSendLimit() {
		return $this->send_limit;
	}

	/**
	 * @return mixed
	 */
	public function getMultiplyByQty() {
		return $this->multiply_by_qty;
	}

	/**
	 * @return mixed
	 */
	public function getAdjustment() {
		return $this->adjustment;
	}

	/**
	 * @return mixed
	 */
	public function getContent() {
		return $this->content;
	}

	/**
	 * @return mixed
	 */
	public function getPeriod() {
		return $this->period;
	}

	/**
	 * @return mixed
	 */
	public function getPeriodType() {
		return $this->period_type;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setActive($value) {
		$this->active = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductId($value) {
		$this->product_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPostType($value) {
		$this->post_type = $value;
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
	public function setMessage($value) {
		$this->message = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSendLimit($value) {
		$this->send_limit = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMultiplyByQty($value) {
		$this->multiply_by_qty = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAdjustment($value) {
		$this->adjustment = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setContent($value) {
		$this->content = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPeriod($value) {
		$this->period = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPeriodType($value) {
		$this->period_type = $value;
		return $this;
	}



}