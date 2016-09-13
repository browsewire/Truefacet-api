<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Salesrule
 */
class Salesrule extends Model
{
    protected $table = 'salesrule';

    protected $primaryKey = 'rule_id';

	public $timestamps = false;

    protected $fillable = [
        'name',
        'description',
        'from_date',
        'to_date',
        'uses_per_customer',
        'is_active',
        'conditions_serialized',
        'actions_serialized',
        'stop_rules_processing',
        'is_advanced',
        'product_ids',
        'sort_order',
        'simple_action',
        'discount_amount',
        'discount_qty',
        'discount_step',
        'simple_free_shipping',
        'apply_to_shipping',
        'times_used',
        'is_rss',
        'coupon_type',
        'use_auto_generation',
        'uses_per_coupon'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getName() {
		return $this->name;
	}

	/**
	 * @return mixed
	 */
	public function getDescription() {
		return $this->description;
	}

	/**
	 * @return mixed
	 */
	public function getFromDate() {
		return $this->from_date;
	}

	/**
	 * @return mixed
	 */
	public function getToDate() {
		return $this->to_date;
	}

	/**
	 * @return mixed
	 */
	public function getUsesPerCustomer() {
		return $this->uses_per_customer;
	}

	/**
	 * @return mixed
	 */
	public function getIsActive() {
		return $this->is_active;
	}

	/**
	 * @return mixed
	 */
	public function getConditionsSerialized() {
		return $this->conditions_serialized;
	}

	/**
	 * @return mixed
	 */
	public function getActionsSerialized() {
		return $this->actions_serialized;
	}

	/**
	 * @return mixed
	 */
	public function getStopRulesProcessing() {
		return $this->stop_rules_processing;
	}

	/**
	 * @return mixed
	 */
	public function getIsAdvanced() {
		return $this->is_advanced;
	}

	/**
	 * @return mixed
	 */
	public function getProductIds() {
		return $this->product_ids;
	}

	/**
	 * @return mixed
	 */
	public function getSortOrder() {
		return $this->sort_order;
	}

	/**
	 * @return mixed
	 */
	public function getSimpleAction() {
		return $this->simple_action;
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
	public function getDiscountQty() {
		return $this->discount_qty;
	}

	/**
	 * @return mixed
	 */
	public function getDiscountStep() {
		return $this->discount_step;
	}

	/**
	 * @return mixed
	 */
	public function getSimpleFreeShipping() {
		return $this->simple_free_shipping;
	}

	/**
	 * @return mixed
	 */
	public function getApplyToShipping() {
		return $this->apply_to_shipping;
	}

	/**
	 * @return mixed
	 */
	public function getTimesUsed() {
		return $this->times_used;
	}

	/**
	 * @return mixed
	 */
	public function getIsRss() {
		return $this->is_rss;
	}

	/**
	 * @return mixed
	 */
	public function getCouponType() {
		return $this->coupon_type;
	}

	/**
	 * @return mixed
	 */
	public function getUseAutoGeneration() {
		return $this->use_auto_generation;
	}

	/**
	 * @return mixed
	 */
	public function getUsesPerCoupon() {
		return $this->uses_per_coupon;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setName($value) {
		$this->name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDescription($value) {
		$this->description = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFromDate($value) {
		$this->from_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setToDate($value) {
		$this->to_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUsesPerCustomer($value) {
		$this->uses_per_customer = $value;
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

	/**
	 * @param $value
	 * @return $this
	 */
	public function setConditionsSerialized($value) {
		$this->conditions_serialized = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setActionsSerialized($value) {
		$this->actions_serialized = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStopRulesProcessing($value) {
		$this->stop_rules_processing = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsAdvanced($value) {
		$this->is_advanced = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductIds($value) {
		$this->product_ids = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSortOrder($value) {
		$this->sort_order = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSimpleAction($value) {
		$this->simple_action = $value;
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
	public function setDiscountQty($value) {
		$this->discount_qty = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDiscountStep($value) {
		$this->discount_step = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSimpleFreeShipping($value) {
		$this->simple_free_shipping = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setApplyToShipping($value) {
		$this->apply_to_shipping = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTimesUsed($value) {
		$this->times_used = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsRss($value) {
		$this->is_rss = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCouponType($value) {
		$this->coupon_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUseAutoGeneration($value) {
		$this->use_auto_generation = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUsesPerCoupon($value) {
		$this->uses_per_coupon = $value;
		return $this;
	}



}