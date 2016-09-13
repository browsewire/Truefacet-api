<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproEbayTemplateShipping
 */
class M2eproEbayTemplateShipping extends Model
{
    protected $table = 'm2epro_ebay_template_shipping';

    public $timestamps = false;

    protected $fillable = [
        'marketplace_id',
        'title',
        'is_custom_template',
        'country',
        'postal_code',
        'address',
        'dispatch_time',
        'local_shipping_rate_table_mode',
        'international_shipping_rate_table_mode',
        'local_shipping_mode',
        'local_shipping_discount_mode',
        'local_shipping_discount_profile_id',
        'cash_on_delivery_cost',
        'international_shipping_mode',
        'international_shipping_discount_mode',
        'international_shipping_discount_profile_id',
        'excluded_locations',
        'cross_border_trade',
        'global_shipping_program',
        'update_date',
        'create_date'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getMarketplaceId() {
		return $this->marketplace_id;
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
	public function getIsCustomTemplate() {
		return $this->is_custom_template;
	}

	/**
	 * @return mixed
	 */
	public function getCountry() {
		return $this->country;
	}

	/**
	 * @return mixed
	 */
	public function getPostalCode() {
		return $this->postal_code;
	}

	/**
	 * @return mixed
	 */
	public function getAddress() {
		return $this->address;
	}

	/**
	 * @return mixed
	 */
	public function getDispatchTime() {
		return $this->dispatch_time;
	}

	/**
	 * @return mixed
	 */
	public function getLocalShippingRateTableMode() {
		return $this->local_shipping_rate_table_mode;
	}

	/**
	 * @return mixed
	 */
	public function getInternationalShippingRateTableMode() {
		return $this->international_shipping_rate_table_mode;
	}

	/**
	 * @return mixed
	 */
	public function getLocalShippingMode() {
		return $this->local_shipping_mode;
	}

	/**
	 * @return mixed
	 */
	public function getLocalShippingDiscountMode() {
		return $this->local_shipping_discount_mode;
	}

	/**
	 * @return mixed
	 */
	public function getLocalShippingDiscountProfileId() {
		return $this->local_shipping_discount_profile_id;
	}

	/**
	 * @return mixed
	 */
	public function getCashOnDeliveryCost() {
		return $this->cash_on_delivery_cost;
	}

	/**
	 * @return mixed
	 */
	public function getInternationalShippingMode() {
		return $this->international_shipping_mode;
	}

	/**
	 * @return mixed
	 */
	public function getInternationalShippingDiscountMode() {
		return $this->international_shipping_discount_mode;
	}

	/**
	 * @return mixed
	 */
	public function getInternationalShippingDiscountProfileId() {
		return $this->international_shipping_discount_profile_id;
	}

	/**
	 * @return mixed
	 */
	public function getExcludedLocations() {
		return $this->excluded_locations;
	}

	/**
	 * @return mixed
	 */
	public function getCrossBorderTrade() {
		return $this->cross_border_trade;
	}

	/**
	 * @return mixed
	 */
	public function getGlobalShippingProgram() {
		return $this->global_shipping_program;
	}

	/**
	 * @return mixed
	 */
	public function getUpdateDate() {
		return $this->update_date;
	}

	/**
	 * @return mixed
	 */
	public function getCreateDate() {
		return $this->create_date;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setMarketplaceId($value) {
		$this->marketplace_id = $value;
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
	public function setIsCustomTemplate($value) {
		$this->is_custom_template = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCountry($value) {
		$this->country = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPostalCode($value) {
		$this->postal_code = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAddress($value) {
		$this->address = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDispatchTime($value) {
		$this->dispatch_time = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLocalShippingRateTableMode($value) {
		$this->local_shipping_rate_table_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setInternationalShippingRateTableMode($value) {
		$this->international_shipping_rate_table_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLocalShippingMode($value) {
		$this->local_shipping_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLocalShippingDiscountMode($value) {
		$this->local_shipping_discount_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLocalShippingDiscountProfileId($value) {
		$this->local_shipping_discount_profile_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCashOnDeliveryCost($value) {
		$this->cash_on_delivery_cost = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setInternationalShippingMode($value) {
		$this->international_shipping_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setInternationalShippingDiscountMode($value) {
		$this->international_shipping_discount_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setInternationalShippingDiscountProfileId($value) {
		$this->international_shipping_discount_profile_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setExcludedLocations($value) {
		$this->excluded_locations = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCrossBorderTrade($value) {
		$this->cross_border_trade = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGlobalShippingProgram($value) {
		$this->global_shipping_program = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUpdateDate($value) {
		$this->update_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCreateDate($value) {
		$this->create_date = $value;
		return $this;
	}



}