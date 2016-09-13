<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CouponAggregatedUpdated
 */
class CouponAggregatedUpdated extends Model
{
    protected $table = 'coupon_aggregated_updated';

    public $timestamps = false;

    protected $fillable = [
        'period',
        'store_id',
        'order_status',
        'coupon_code',
        'coupon_uses',
        'subtotal_amount',
        'discount_amount',
        'total_amount',
        'subtotal_amount_actual',
        'discount_amount_actual',
        'total_amount_actual',
        'rule_name'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getPeriod() {
		return $this->period;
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
	public function getOrderStatus() {
		return $this->order_status;
	}

	/**
	 * @return mixed
	 */
	public function getCouponCode() {
		return $this->coupon_code;
	}

	/**
	 * @return mixed
	 */
	public function getCouponUses() {
		return $this->coupon_uses;
	}

	/**
	 * @return mixed
	 */
	public function getSubtotalAmount() {
		return $this->subtotal_amount;
	}

	/**
	 * @return mixed
	 */
	public function getDiscountAmount() {
		return $this->discount_amount;
	}

	/**
	 * @return mixed
	 */
	public function getTotalAmount() {
		return $this->total_amount;
	}

	/**
	 * @return mixed
	 */
	public function getSubtotalAmountActual() {
		return $this->subtotal_amount_actual;
	}

	/**
	 * @return mixed
	 */
	public function getDiscountAmountActual() {
		return $this->discount_amount_actual;
	}

	/**
	 * @return mixed
	 */
	public function getTotalAmountActual() {
		return $this->total_amount_actual;
	}

	/**
	 * @return mixed
	 */
	public function getRuleName() {
		return $this->rule_name;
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
	public function setStoreId($value) {
		$this->store_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOrderStatus($value) {
		$this->order_status = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCouponCode($value) {
		$this->coupon_code = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCouponUses($value) {
		$this->coupon_uses = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSubtotalAmount($value) {
		$this->subtotal_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDiscountAmount($value) {
		$this->discount_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTotalAmount($value) {
		$this->total_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSubtotalAmountActual($value) {
		$this->subtotal_amount_actual = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDiscountAmountActual($value) {
		$this->discount_amount_actual = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTotalAmountActual($value) {
		$this->total_amount_actual = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRuleName($value) {
		$this->rule_name = $value;
		return $this;
	}



}