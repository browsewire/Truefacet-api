<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class BrontoReminderRuleCoupon
 */
class BrontoReminderRuleCoupon extends Model
{
    protected $table = 'bronto_reminder_rule_coupon';

    public $timestamps = true;

    protected $fillable = [
        'rule_id',
        'coupon_id',
        'product_recommendation_id',
        'unique_id',
        'store_id',
        'customer_id',
        'customer_email',
        'quote_id',
        'wishlist_id',
        'associated_at',
        'emails_failed',
        'is_active'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getRuleId() {
		return $this->rule_id;
	}

	/**
	 * @return mixed
	 */
	public function getCouponId() {
		return $this->coupon_id;
	}

	/**
	 * @return mixed
	 */
	public function getProductRecommendationId() {
		return $this->product_recommendation_id;
	}

	/**
	 * @return mixed
	 */
	public function getUniqueId() {
		return $this->unique_id;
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
	public function getCustomerId() {
		return $this->customer_id;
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
	public function getQuoteId() {
		return $this->quote_id;
	}

	/**
	 * @return mixed
	 */
	public function getWishlistId() {
		return $this->wishlist_id;
	}

	/**
	 * @return mixed
	 */
	public function getAssociatedAt() {
		return $this->associated_at;
	}

	/**
	 * @return mixed
	 */
	public function getEmailsFailed() {
		return $this->emails_failed;
	}

	/**
	 * @return mixed
	 */
	public function getIsActive() {
		return $this->is_active;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setRuleId($value) {
		$this->rule_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCouponId($value) {
		$this->coupon_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductRecommendationId($value) {
		$this->product_recommendation_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUniqueId($value) {
		$this->unique_id = $value;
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
	public function setCustomerId($value) {
		$this->customer_id = $value;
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
	public function setQuoteId($value) {
		$this->quote_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWishlistId($value) {
		$this->wishlist_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAssociatedAt($value) {
		$this->associated_at = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEmailsFailed($value) {
		$this->emails_failed = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsActive($value) {
		$this->is_active = $value;
		return $this;
	}



}