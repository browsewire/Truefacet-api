<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class BrontoReviewsLog
 */
class BrontoReviewsLog extends Model
{
    protected $table = 'bronto_reviews_log';

    protected $primaryKey = 'log_id';

	public $timestamps = false;

    protected $fillable = [
        'order_id',
        'order_increment_id',
        'post_id',
        'post_name',
        'product_id',
        'product_name',
        'store_id',
        'delivery_id',
        'customer_email',
        'message_id',
        'message_name',
        'delivery_date',
        'cancelled',
        'fields'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getOrderId() {
		return $this->order_id;
	}

	/**
	 * @return mixed
	 */
	public function getOrderIncrementId() {
		return $this->order_increment_id;
	}

	/**
	 * @return mixed
	 */
	public function getPostId() {
		return $this->post_id;
	}

	/**
	 * @return mixed
	 */
	public function getPostName() {
		return $this->post_name;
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
	public function getProductName() {
		return $this->product_name;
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
	public function getDeliveryId() {
		return $this->delivery_id;
	}

	/**
	 * @return mixed
	 */
	public function getCustomerEmail() {
		return $this->customer_email;
	}

	/**
	 * @return mixed
	 */
	public function getMessageId() {
		return $this->message_id;
	}

	/**
	 * @return mixed
	 */
	public function getMessageName() {
		return $this->message_name;
	}

	/**
	 * @return mixed
	 */
	public function getDeliveryDate() {
		return $this->delivery_date;
	}

	/**
	 * @return mixed
	 */
	public function getCancelled() {
		return $this->cancelled;
	}

	/**
	 * @return mixed
	 */
	public function getFields() {
		return $this->fields;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setOrderId($value) {
		$this->order_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOrderIncrementId($value) {
		$this->order_increment_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPostId($value) {
		$this->post_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPostName($value) {
		$this->post_name = $value;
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
	public function setProductName($value) {
		$this->product_name = $value;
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
	public function setDeliveryId($value) {
		$this->delivery_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomerEmail($value) {
		$this->customer_email = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMessageId($value) {
		$this->message_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMessageName($value) {
		$this->message_name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDeliveryDate($value) {
		$this->delivery_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCancelled($value) {
		$this->cancelled = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFields($value) {
		$this->fields = $value;
		return $this;
	}



}