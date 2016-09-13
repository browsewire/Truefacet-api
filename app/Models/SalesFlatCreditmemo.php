<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesFlatCreditmemo
 */
class SalesFlatCreditmemo extends Model
{
    protected $table = 'sales_flat_creditmemo';

    protected $primaryKey = 'entity_id';

	public $timestamps = true;

    protected $fillable = [
        'store_id',
        'adjustment_positive',
        'base_shipping_tax_amount',
        'store_to_order_rate',
        'base_discount_amount',
        'base_to_order_rate',
        'grand_total',
        'base_adjustment_negative',
        'base_subtotal_incl_tax',
        'shipping_amount',
        'subtotal_incl_tax',
        'adjustment_negative',
        'base_shipping_amount',
        'store_to_base_rate',
        'base_to_global_rate',
        'base_adjustment',
        'base_subtotal',
        'discount_amount',
        'subtotal',
        'adjustment',
        'base_grand_total',
        'base_adjustment_positive',
        'base_tax_amount',
        'shipping_tax_amount',
        'tax_amount',
        'order_id',
        'email_sent',
        'creditmemo_status',
        'state',
        'shipping_address_id',
        'billing_address_id',
        'invoice_id',
        'cybersource_token',
        'store_currency_code',
        'order_currency_code',
        'base_currency_code',
        'global_currency_code',
        'transaction_id',
        'increment_id',
        'hidden_tax_amount',
        'base_hidden_tax_amount',
        'shipping_hidden_tax_amount',
        'base_shipping_hidden_tax_amnt',
        'shipping_incl_tax',
        'base_shipping_incl_tax',
        'discount_description'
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
	public function getAdjustmentPositive() {
		return $this->adjustment_positive;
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
	public function getStoreToOrderRate() {
		return $this->store_to_order_rate;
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
	public function getBaseAdjustmentNegative() {
		return $this->base_adjustment_negative;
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
	public function getAdjustmentNegative() {
		return $this->adjustment_negative;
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
	public function getStoreToBaseRate() {
		return $this->store_to_base_rate;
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
	public function getBaseAdjustment() {
		return $this->base_adjustment;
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
	public function getSubtotal() {
		return $this->subtotal;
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
	public function getBaseGrandTotal() {
		return $this->base_grand_total;
	}

	/**
	 * @return mixed
	 */
	public function getBaseAdjustmentPositive() {
		return $this->base_adjustment_positive;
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
	public function getCreditmemoStatus() {
		return $this->creditmemo_status;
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
	public function getBillingAddressId() {
		return $this->billing_address_id;
	}

	/**
	 * @return mixed
	 */
	public function getInvoiceId() {
		return $this->invoice_id;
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
	public function getTransactionId() {
		return $this->transaction_id;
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
	public function getDiscountDescription() {
		return $this->discount_description;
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
	public function setAdjustmentPositive($value) {
		$this->adjustment_positive = $value;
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
	public function setStoreToOrderRate($value) {
		$this->store_to_order_rate = $value;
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
	public function setBaseAdjustmentNegative($value) {
		$this->base_adjustment_negative = $value;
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
	public function setAdjustmentNegative($value) {
		$this->adjustment_negative = $value;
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
	public function setStoreToBaseRate($value) {
		$this->store_to_base_rate = $value;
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
	public function setBaseAdjustment($value) {
		$this->base_adjustment = $value;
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
	public function setSubtotal($value) {
		$this->subtotal = $value;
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
	public function setBaseGrandTotal($value) {
		$this->base_grand_total = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseAdjustmentPositive($value) {
		$this->base_adjustment_positive = $value;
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
	public function setCreditmemoStatus($value) {
		$this->creditmemo_status = $value;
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
	public function setBillingAddressId($value) {
		$this->billing_address_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setInvoiceId($value) {
		$this->invoice_id = $value;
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
	public function setTransactionId($value) {
		$this->transaction_id = $value;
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
	public function setDiscountDescription($value) {
		$this->discount_description = $value;
		return $this;
	}



}