<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesRecurringProfile
 */
class SalesRecurringProfile extends Model
{
    protected $table = 'sales_recurring_profile';

    protected $primaryKey = 'profile_id';

	public $timestamps = true;

    protected $fillable = [
        'state',
        'customer_id',
        'store_id',
        'method_code',
        'reference_id',
        'subscriber_name',
        'start_datetime',
        'internal_reference_id',
        'schedule_description',
        'suspension_threshold',
        'bill_failed_later',
        'period_unit',
        'period_frequency',
        'period_max_cycles',
        'billing_amount',
        'trial_period_unit',
        'trial_period_frequency',
        'trial_period_max_cycles',
        'trial_billing_amount',
        'currency_code',
        'shipping_amount',
        'tax_amount',
        'init_amount',
        'init_may_fail',
        'order_info',
        'order_item_info',
        'billing_address_info',
        'shipping_address_info',
        'profile_vendor_info',
        'additional_info'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getState() {
		return $this->state;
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
	public function getStoreId() {
		return $this->store_id;
	}

	/**
	 * @return mixed
	 */
	public function getMethodCode() {
		return $this->method_code;
	}

	/**
	 * @return mixed
	 */
	public function getReferenceId() {
		return $this->reference_id;
	}

	/**
	 * @return mixed
	 */
	public function getSubscriberName() {
		return $this->subscriber_name;
	}

	/**
	 * @return mixed
	 */
	public function getStartDatetime() {
		return $this->start_datetime;
	}

	/**
	 * @return mixed
	 */
	public function getInternalReferenceId() {
		return $this->internal_reference_id;
	}

	/**
	 * @return mixed
	 */
	public function getScheduleDescription() {
		return $this->schedule_description;
	}

	/**
	 * @return mixed
	 */
	public function getSuspensionThreshold() {
		return $this->suspension_threshold;
	}

	/**
	 * @return mixed
	 */
	public function getBillFailedLater() {
		return $this->bill_failed_later;
	}

	/**
	 * @return mixed
	 */
	public function getPeriodUnit() {
		return $this->period_unit;
	}

	/**
	 * @return mixed
	 */
	public function getPeriodFrequency() {
		return $this->period_frequency;
	}

	/**
	 * @return mixed
	 */
	public function getPeriodMaxCycles() {
		return $this->period_max_cycles;
	}

	/**
	 * @return mixed
	 */
	public function getBillingAmount() {
		return $this->billing_amount;
	}

	/**
	 * @return mixed
	 */
	public function getTrialPeriodUnit() {
		return $this->trial_period_unit;
	}

	/**
	 * @return mixed
	 */
	public function getTrialPeriodFrequency() {
		return $this->trial_period_frequency;
	}

	/**
	 * @return mixed
	 */
	public function getTrialPeriodMaxCycles() {
		return $this->trial_period_max_cycles;
	}

	/**
	 * @return mixed
	 */
	public function getTrialBillingAmount() {
		return $this->trial_billing_amount;
	}

	/**
	 * @return mixed
	 */
	public function getCurrencyCode() {
		return $this->currency_code;
	}

	/**
	 * @return mixed
	 */
	public function getShippingAmount() {
		return $this->shipping_amount;
	}

	/**
	 * @return mixed
	 */
	public function getTaxAmount() {
		return $this->tax_amount;
	}

	/**
	 * @return mixed
	 */
	public function getInitAmount() {
		return $this->init_amount;
	}

	/**
	 * @return mixed
	 */
	public function getInitMayFail() {
		return $this->init_may_fail;
	}

	/**
	 * @return mixed
	 */
	public function getOrderInfo() {
		return $this->order_info;
	}

	/**
	 * @return mixed
	 */
	public function getOrderItemInfo() {
		return $this->order_item_info;
	}

	/**
	 * @return mixed
	 */
	public function getBillingAddressInfo() {
		return $this->billing_address_info;
	}

	/**
	 * @return mixed
	 */
	public function getShippingAddressInfo() {
		return $this->shipping_address_info;
	}

	/**
	 * @return mixed
	 */
	public function getProfileVendorInfo() {
		return $this->profile_vendor_info;
	}

	/**
	 * @return mixed
	 */
	public function getAdditionalInfo() {
		return $this->additional_info;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setState($value) {
		$this->state = $value;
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
	public function setStoreId($value) {
		$this->store_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMethodCode($value) {
		$this->method_code = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setReferenceId($value) {
		$this->reference_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSubscriberName($value) {
		$this->subscriber_name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStartDatetime($value) {
		$this->start_datetime = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setInternalReferenceId($value) {
		$this->internal_reference_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setScheduleDescription($value) {
		$this->schedule_description = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSuspensionThreshold($value) {
		$this->suspension_threshold = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBillFailedLater($value) {
		$this->bill_failed_later = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPeriodUnit($value) {
		$this->period_unit = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPeriodFrequency($value) {
		$this->period_frequency = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPeriodMaxCycles($value) {
		$this->period_max_cycles = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBillingAmount($value) {
		$this->billing_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTrialPeriodUnit($value) {
		$this->trial_period_unit = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTrialPeriodFrequency($value) {
		$this->trial_period_frequency = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTrialPeriodMaxCycles($value) {
		$this->trial_period_max_cycles = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTrialBillingAmount($value) {
		$this->trial_billing_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCurrencyCode($value) {
		$this->currency_code = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingAmount($value) {
		$this->shipping_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTaxAmount($value) {
		$this->tax_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setInitAmount($value) {
		$this->init_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setInitMayFail($value) {
		$this->init_may_fail = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOrderInfo($value) {
		$this->order_info = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOrderItemInfo($value) {
		$this->order_item_info = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBillingAddressInfo($value) {
		$this->billing_address_info = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingAddressInfo($value) {
		$this->shipping_address_info = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProfileVendorInfo($value) {
		$this->profile_vendor_info = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAdditionalInfo($value) {
		$this->additional_info = $value;
		return $this;
	}



}