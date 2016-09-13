<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesFlatQuote
 */
class SalesFlatQuote extends Model
{
    protected $table = 'sales_flat_quote';

    protected $primaryKey = 'entity_id';

	public $timestamps = true;

    protected $fillable = [
        'store_id',
        'converted_at',
        'is_active',
        'is_virtual',
        'is_multi_shipping',
        'items_count',
        'items_qty',
        'orig_order_id',
        'store_to_base_rate',
        'store_to_quote_rate',
        'base_to_global_rate',
        'base_to_quote_rate',
        'global_currency_code',
        'base_currency_code',
        'store_currency_code',
        'quote_currency_code',
        'grand_total',
        'base_grand_total',
        'checkout_method',
        'customer_id',
        'customer_tax_class_id',
        'customer_group_id',
        'customer_email',
        'customer_prefix',
        'customer_firstname',
        'customer_middlename',
        'customer_lastname',
        'customer_suffix',
        'customer_dob',
        'customer_note',
        'customer_note_notify',
        'customer_is_guest',
        'customer_taxvat',
        'remote_ip',
        'applied_rule_ids',
        'reserved_order_id',
        'password_hash',
        'coupon_code',
        'subtotal',
        'base_subtotal',
        'subtotal_with_discount',
        'base_subtotal_with_discount',
        'gift_message_id',
        'is_changed',
        'trigger_recollect',
        'ext_shipping_info',
        'customer_gender',
        'is_persistent',
        'rewardpoints_description',
        'rewardpoints_quantity',
        'base_rewardpoints',
        'rewardpoints',
        'rewardpoints_referrer',
        'rewardpoints_gathered',
        'rewardpoints_cart_rule_text'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getStoreId() {
		return $this->store_id;
	}

	/**
	 * @return mixed
	 */
	public function getConvertedAt() {
		return $this->converted_at;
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
	public function getIsVirtual() {
		return $this->is_virtual;
	}

	/**
	 * @return mixed
	 */
	public function getIsMultiShipping() {
		return $this->is_multi_shipping;
	}

	/**
	 * @return mixed
	 */
	public function getItemsCount() {
		return $this->items_count;
	}

	/**
	 * @return mixed
	 */
	public function getItemsQty() {
		return $this->items_qty;
	}

	/**
	 * @return mixed
	 */
	public function getOrigOrderId() {
		return $this->orig_order_id;
	}

	/**
	 * @return mixed
	 */
	public function getStoreToBaseRate() {
		return $this->store_to_base_rate;
	}

	/**
	 * @return mixed
	 */
	public function getStoreToQuoteRate() {
		return $this->store_to_quote_rate;
	}

	/**
	 * @return mixed
	 */
	public function getBaseToGlobalRate() {
		return $this->base_to_global_rate;
	}

	/**
	 * @return mixed
	 */
	public function getBaseToQuoteRate() {
		return $this->base_to_quote_rate;
	}

	/**
	 * @return mixed
	 */
	public function getGlobalCurrencyCode() {
		return $this->global_currency_code;
	}

	/**
	 * @return mixed
	 */
	public function getBaseCurrencyCode() {
		return $this->base_currency_code;
	}

	/**
	 * @return mixed
	 */
	public function getStoreCurrencyCode() {
		return $this->store_currency_code;
	}

	/**
	 * @return mixed
	 */
	public function getQuoteCurrencyCode() {
		return $this->quote_currency_code;
	}

	/**
	 * @return mixed
	 */
	public function getGrandTotal() {
		return $this->grand_total;
	}

	/**
	 * @return mixed
	 */
	public function getBaseGrandTotal() {
		return $this->base_grand_total;
	}

	/**
	 * @return mixed
	 */
	public function getCheckoutMethod() {
		return $this->checkout_method;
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
	public function getCustomerTaxClassId() {
		return $this->customer_tax_class_id;
	}

	/**
	 * @return mixed
	 */
	public function getCustomerGroupId() {
		return $this->customer_group_id;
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
	public function getCustomerPrefix() {
		return $this->customer_prefix;
	}

	/**
	 * @return mixed
	 */
	public function getCustomerFirstname() {
		return $this->customer_firstname;
	}

	/**
	 * @return mixed
	 */
	public function getCustomerMiddlename() {
		return $this->customer_middlename;
	}

	/**
	 * @return mixed
	 */
	public function getCustomerLastname() {
		return $this->customer_lastname;
	}

	/**
	 * @return mixed
	 */
	public function getCustomerSuffix() {
		return $this->customer_suffix;
	}

	/**
	 * @return mixed
	 */
	public function getCustomerDob() {
		return $this->customer_dob;
	}

	/**
	 * @return mixed
	 */
	public function getCustomerNote() {
		return $this->customer_note;
	}

	/**
	 * @return mixed
	 */
	public function getCustomerNoteNotify() {
		return $this->customer_note_notify;
	}

	/**
	 * @return mixed
	 */
	public function getCustomerIsGuest() {
		return $this->customer_is_guest;
	}

	/**
	 * @return mixed
	 */
	public function getCustomerTaxvat() {
		return $this->customer_taxvat;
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
	public function getAppliedRuleIds() {
		return $this->applied_rule_ids;
	}

	/**
	 * @return mixed
	 */
	public function getReservedOrderId() {
		return $this->reserved_order_id;
	}

	/**
	 * @return mixed
	 */
	public function getPasswordHash() {
		return $this->password_hash;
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
	public function getSubtotal() {
		return $this->subtotal;
	}

	/**
	 * @return mixed
	 */
	public function getBaseSubtotal() {
		return $this->base_subtotal;
	}

	/**
	 * @return mixed
	 */
	public function getSubtotalWithDiscount() {
		return $this->subtotal_with_discount;
	}

	/**
	 * @return mixed
	 */
	public function getBaseSubtotalWithDiscount() {
		return $this->base_subtotal_with_discount;
	}

	/**
	 * @return mixed
	 */
	public function getGiftMessageId() {
		return $this->gift_message_id;
	}

	/**
	 * @return mixed
	 */
	public function getIsChanged() {
		return $this->is_changed;
	}

	/**
	 * @return mixed
	 */
	public function getTriggerRecollect() {
		return $this->trigger_recollect;
	}

	/**
	 * @return mixed
	 */
	public function getExtShippingInfo() {
		return $this->ext_shipping_info;
	}

	/**
	 * @return mixed
	 */
	public function getCustomerGender() {
		return $this->customer_gender;
	}

	/**
	 * @return mixed
	 */
	public function getIsPersistent() {
		return $this->is_persistent;
	}

	/**
	 * @return mixed
	 */
	public function getRewardpointsDescription() {
		return $this->rewardpoints_description;
	}

	/**
	 * @return mixed
	 */
	public function getRewardpointsQuantity() {
		return $this->rewardpoints_quantity;
	}

	/**
	 * @return mixed
	 */
	public function getBaseRewardpoints() {
		return $this->base_rewardpoints;
	}

	/**
	 * @return mixed
	 */
	public function getRewardpoints() {
		return $this->rewardpoints;
	}

	/**
	 * @return mixed
	 */
	public function getRewardpointsReferrer() {
		return $this->rewardpoints_referrer;
	}

	/**
	 * @return mixed
	 */
	public function getRewardpointsGathered() {
		return $this->rewardpoints_gathered;
	}

	/**
	 * @return mixed
	 */
	public function getRewardpointsCartRuleText() {
		return $this->rewardpoints_cart_rule_text;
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
	public function setConvertedAt($value) {
		$this->converted_at = $value;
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
	public function setIsVirtual($value) {
		$this->is_virtual = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsMultiShipping($value) {
		$this->is_multi_shipping = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setItemsCount($value) {
		$this->items_count = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setItemsQty($value) {
		$this->items_qty = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOrigOrderId($value) {
		$this->orig_order_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStoreToBaseRate($value) {
		$this->store_to_base_rate = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStoreToQuoteRate($value) {
		$this->store_to_quote_rate = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseToGlobalRate($value) {
		$this->base_to_global_rate = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseToQuoteRate($value) {
		$this->base_to_quote_rate = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGlobalCurrencyCode($value) {
		$this->global_currency_code = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseCurrencyCode($value) {
		$this->base_currency_code = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStoreCurrencyCode($value) {
		$this->store_currency_code = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQuoteCurrencyCode($value) {
		$this->quote_currency_code = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGrandTotal($value) {
		$this->grand_total = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseGrandTotal($value) {
		$this->base_grand_total = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCheckoutMethod($value) {
		$this->checkout_method = $value;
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
	public function setCustomerTaxClassId($value) {
		$this->customer_tax_class_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomerGroupId($value) {
		$this->customer_group_id = $value;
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
	public function setCustomerPrefix($value) {
		$this->customer_prefix = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomerFirstname($value) {
		$this->customer_firstname = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomerMiddlename($value) {
		$this->customer_middlename = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomerLastname($value) {
		$this->customer_lastname = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomerSuffix($value) {
		$this->customer_suffix = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomerDob($value) {
		$this->customer_dob = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomerNote($value) {
		$this->customer_note = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomerNoteNotify($value) {
		$this->customer_note_notify = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomerIsGuest($value) {
		$this->customer_is_guest = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomerTaxvat($value) {
		$this->customer_taxvat = $value;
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
	public function setAppliedRuleIds($value) {
		$this->applied_rule_ids = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setReservedOrderId($value) {
		$this->reserved_order_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPasswordHash($value) {
		$this->password_hash = $value;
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
	public function setSubtotal($value) {
		$this->subtotal = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseSubtotal($value) {
		$this->base_subtotal = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSubtotalWithDiscount($value) {
		$this->subtotal_with_discount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseSubtotalWithDiscount($value) {
		$this->base_subtotal_with_discount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGiftMessageId($value) {
		$this->gift_message_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsChanged($value) {
		$this->is_changed = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTriggerRecollect($value) {
		$this->trigger_recollect = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setExtShippingInfo($value) {
		$this->ext_shipping_info = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomerGender($value) {
		$this->customer_gender = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsPersistent($value) {
		$this->is_persistent = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRewardpointsDescription($value) {
		$this->rewardpoints_description = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRewardpointsQuantity($value) {
		$this->rewardpoints_quantity = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseRewardpoints($value) {
		$this->base_rewardpoints = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRewardpoints($value) {
		$this->rewardpoints = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRewardpointsReferrer($value) {
		$this->rewardpoints_referrer = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRewardpointsGathered($value) {
		$this->rewardpoints_gathered = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRewardpointsCartRuleText($value) {
		$this->rewardpoints_cart_rule_text = $value;
		return $this;
	}



}