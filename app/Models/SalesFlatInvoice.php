<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesFlatInvoice
 */
class SalesFlatInvoice extends Model
{
    protected $table = 'sales_flat_invoice';

    protected $primaryKey = 'entity_id';

	public $timestamps = true;

    protected $fillable = [
        'store_id',
        'base_grand_total',
        'shipping_tax_amount',
        'tax_amount',
        'base_tax_amount',
        'store_to_order_rate',
        'base_shipping_tax_amount',
        'base_discount_amount',
        'base_to_order_rate',
        'grand_total',
        'shipping_amount',
        'subtotal_incl_tax',
        'base_subtotal_incl_tax',
        'store_to_base_rate',
        'base_shipping_amount',
        'total_qty',
        'base_to_global_rate',
        'subtotal',
        'base_subtotal',
        'discount_amount',
        'billing_address_id',
        'is_used_for_refund',
        'order_id',
        'email_sent',
        'can_void_flag',
        'state',
        'shipping_address_id',
        'cybersource_token',
        'store_currency_code',
        'transaction_id',
        'order_currency_code',
        'base_currency_code',
        'global_currency_code',
        'increment_id',
        'customer_id',
        'invoice_status_id',
        'invoice_type',
        'is_virtual',
        'real_order_id',
        'total_due',
        'total_paid',
        'hidden_tax_amount',
        'base_hidden_tax_amount',
        'shipping_hidden_tax_amount',
        'base_shipping_hidden_tax_amnt',
        'shipping_incl_tax',
        'base_shipping_incl_tax',
        'base_total_refunded',
        'discount_description',
        'rewardpoints_gathered',
        'rewardpoints_description',
        'rewardpoints_quantity',
        'base_rewardpoints',
        'rewardpoints',
        'rewardpoints_referrer',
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
	public function getBaseGrandTotal() {
		return $this->base_grand_total;
	}

	/**
	 * @return mixed
	 */
	public function getShippingTaxAmount() {
		return $this->shipping_tax_amount;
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
	public function getBaseTaxAmount() {
		return $this->base_tax_amount;
	}

	/**
	 * @return mixed
	 */
	public function getStoreToOrderRate() {
		return $this->store_to_order_rate;
	}

	/**
	 * @return mixed
	 */
	public function getBaseShippingTaxAmount() {
		return $this->base_shipping_tax_amount;
	}

	/**
	 * @return mixed
	 */
	public function getBaseDiscountAmount() {
		return $this->base_discount_amount;
	}

	/**
	 * @return mixed
	 */
	public function getBaseToOrderRate() {
		return $this->base_to_order_rate;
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
	public function getShippingAmount() {
		return $this->shipping_amount;
	}

	/**
	 * @return mixed
	 */
	public function getSubtotalInclTax() {
		return $this->subtotal_incl_tax;
	}

	/**
	 * @return mixed
	 */
	public function getBaseSubtotalInclTax() {
		return $this->base_subtotal_incl_tax;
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
	public function getBaseShippingAmount() {
		return $this->base_shipping_amount;
	}

	/**
	 * @return mixed
	 */
	public function getTotalQty() {
		return $this->total_qty;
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
	public function getDiscountAmount() {
		return $this->discount_amount;
	}

	/**
	 * @return mixed
	 */
	public function getBillingAddressId() {
		return $this->billing_address_id;
	}

	/**
	 * @return mixed
	 */
	public function getIsUsedForRefund() {
		return $this->is_used_for_refund;
	}

	/**
	 * @return mixed
	 */
	public function getOrderId() {
		return $this->order_id;
	}

	/**
	 * @return mixed
	 */
	public function getEmailSent() {
		return $this->email_sent;
	}

	/**
	 * @return mixed
	 */
	public function getCanVoidFlag() {
		return $this->can_void_flag;
	}

	/**
	 * @return mixed
	 */
	public function getState() {
		return $this->state;
	}

	/**
	 * @return mixed
	 */
	public function getShippingAddressId() {
		return $this->shipping_address_id;
	}

	/**
	 * @return mixed
	 */
	public function getCybersourceToken() {
		return $this->cybersource_token;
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
	public function getTransactionId() {
		return $this->transaction_id;
	}

	/**
	 * @return mixed
	 */
	public function getOrderCurrencyCode() {
		return $this->order_currency_code;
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
	public function getGlobalCurrencyCode() {
		return $this->global_currency_code;
	}

	/**
	 * @return mixed
	 */
	public function getIncrementId() {
		return $this->increment_id;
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
	public function getInvoiceStatusId() {
		return $this->invoice_status_id;
	}

	/**
	 * @return mixed
	 */
	public function getInvoiceType() {
		return $this->invoice_type;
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
	public function getRealOrderId() {
		return $this->real_order_id;
	}

	/**
	 * @return mixed
	 */
	public function getTotalDue() {
		return $this->total_due;
	}

	/**
	 * @return mixed
	 */
	public function getTotalPaid() {
		return $this->total_paid;
	}

	/**
	 * @return mixed
	 */
	public function getHiddenTaxAmount() {
		return $this->hidden_tax_amount;
	}

	/**
	 * @return mixed
	 */
	public function getBaseHiddenTaxAmount() {
		return $this->base_hidden_tax_amount;
	}

	/**
	 * @return mixed
	 */
	public function getShippingHiddenTaxAmount() {
		return $this->shipping_hidden_tax_amount;
	}

	/**
	 * @return mixed
	 */
	public function getBaseShippingHiddenTaxAmnt() {
		return $this->base_shipping_hidden_tax_amnt;
	}

	/**
	 * @return mixed
	 */
	public function getShippingInclTax() {
		return $this->shipping_incl_tax;
	}

	/**
	 * @return mixed
	 */
	public function getBaseShippingInclTax() {
		return $this->base_shipping_incl_tax;
	}

	/**
	 * @return mixed
	 */
	public function getBaseTotalRefunded() {
		return $this->base_total_refunded;
	}

	/**
	 * @return mixed
	 */
	public function getDiscountDescription() {
		return $this->discount_description;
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
	public function setBaseGrandTotal($value) {
		$this->base_grand_total = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingTaxAmount($value) {
		$this->shipping_tax_amount = $value;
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
	public function setBaseTaxAmount($value) {
		$this->base_tax_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStoreToOrderRate($value) {
		$this->store_to_order_rate = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseShippingTaxAmount($value) {
		$this->base_shipping_tax_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseDiscountAmount($value) {
		$this->base_discount_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseToOrderRate($value) {
		$this->base_to_order_rate = $value;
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
	public function setShippingAmount($value) {
		$this->shipping_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSubtotalInclTax($value) {
		$this->subtotal_incl_tax = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseSubtotalInclTax($value) {
		$this->base_subtotal_incl_tax = $value;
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
	public function setBaseShippingAmount($value) {
		$this->base_shipping_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTotalQty($value) {
		$this->total_qty = $value;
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
	public function setDiscountAmount($value) {
		$this->discount_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBillingAddressId($value) {
		$this->billing_address_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsUsedForRefund($value) {
		$this->is_used_for_refund = $value;
		return $this;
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
	public function setEmailSent($value) {
		$this->email_sent = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCanVoidFlag($value) {
		$this->can_void_flag = $value;
		return $this;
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
	public function setShippingAddressId($value) {
		$this->shipping_address_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCybersourceToken($value) {
		$this->cybersource_token = $value;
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
	public function setTransactionId($value) {
		$this->transaction_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOrderCurrencyCode($value) {
		$this->order_currency_code = $value;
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
	public function setGlobalCurrencyCode($value) {
		$this->global_currency_code = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIncrementId($value) {
		$this->increment_id = $value;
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
	public function setInvoiceStatusId($value) {
		$this->invoice_status_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setInvoiceType($value) {
		$this->invoice_type = $value;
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
	public function setRealOrderId($value) {
		$this->real_order_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTotalDue($value) {
		$this->total_due = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTotalPaid($value) {
		$this->total_paid = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHiddenTaxAmount($value) {
		$this->hidden_tax_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseHiddenTaxAmount($value) {
		$this->base_hidden_tax_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingHiddenTaxAmount($value) {
		$this->shipping_hidden_tax_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseShippingHiddenTaxAmnt($value) {
		$this->base_shipping_hidden_tax_amnt = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingInclTax($value) {
		$this->shipping_incl_tax = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseShippingInclTax($value) {
		$this->base_shipping_incl_tax = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseTotalRefunded($value) {
		$this->base_total_refunded = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDiscountDescription($value) {
		$this->discount_description = $value;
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
	public function setRewardpointsCartRuleText($value) {
		$this->rewardpoints_cart_rule_text = $value;
		return $this;
	}



}