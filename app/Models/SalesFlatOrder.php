<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesFlatOrder
 */
class SalesFlatOrder extends Model
{
    protected $table = 'sales_flat_order';

    protected $primaryKey = 'entity_id';

	public $timestamps = true;

    protected $fillable = [
        'state',
        'status',
        'coupon_code',
        'protect_code',
        'shipping_description',
        'is_virtual',
        'store_id',
        'customer_id',
        'base_discount_amount',
        'base_discount_canceled',
        'base_discount_invoiced',
        'base_discount_refunded',
        'base_grand_total',
        'base_shipping_amount',
        'base_shipping_canceled',
        'base_shipping_invoiced',
        'base_shipping_refunded',
        'base_shipping_tax_amount',
        'base_shipping_tax_refunded',
        'base_subtotal',
        'base_subtotal_canceled',
        'base_subtotal_invoiced',
        'base_subtotal_refunded',
        'base_tax_amount',
        'base_tax_canceled',
        'base_tax_invoiced',
        'base_tax_refunded',
        'base_to_global_rate',
        'base_to_order_rate',
        'base_total_canceled',
        'base_total_invoiced',
        'base_total_invoiced_cost',
        'base_total_offline_refunded',
        'base_total_online_refunded',
        'base_total_paid',
        'base_total_qty_ordered',
        'base_total_refunded',
        'discount_amount',
        'discount_canceled',
        'discount_invoiced',
        'discount_refunded',
        'grand_total',
        'shipping_amount',
        'shipping_canceled',
        'shipping_invoiced',
        'shipping_refunded',
        'shipping_tax_amount',
        'shipping_tax_refunded',
        'store_to_base_rate',
        'store_to_order_rate',
        'subtotal',
        'subtotal_canceled',
        'subtotal_invoiced',
        'subtotal_refunded',
        'tax_amount',
        'tax_canceled',
        'tax_invoiced',
        'tax_refunded',
        'total_canceled',
        'total_invoiced',
        'total_offline_refunded',
        'total_online_refunded',
        'total_paid',
        'total_qty_ordered',
        'total_refunded',
        'can_ship_partially',
        'can_ship_partially_item',
        'customer_is_guest',
        'customer_note_notify',
        'billing_address_id',
        'customer_group_id',
        'edit_increment',
        'email_sent',
        'forced_shipment_with_invoice',
        'gift_message_id',
        'payment_auth_expiration',
        'paypal_ipn_customer_notified',
        'quote_address_id',
        'quote_id',
        'shipping_address_id',
        'adjustment_negative',
        'adjustment_positive',
        'base_adjustment_negative',
        'base_adjustment_positive',
        'base_shipping_discount_amount',
        'base_subtotal_incl_tax',
        'base_total_due',
        'payment_authorization_amount',
        'shipping_discount_amount',
        'subtotal_incl_tax',
        'total_due',
        'weight',
        'customer_dob',
        'increment_id',
        'applied_rule_ids',
        'base_currency_code',
        'customer_email',
        'customer_firstname',
        'customer_lastname',
        'customer_middlename',
        'customer_prefix',
        'customer_suffix',
        'customer_taxvat',
        'discount_description',
        'ext_customer_id',
        'ext_order_id',
        'global_currency_code',
        'hold_before_state',
        'hold_before_status',
        'order_currency_code',
        'original_increment_id',
        'relation_child_id',
        'relation_child_real_id',
        'relation_parent_id',
        'relation_parent_real_id',
        'remote_ip',
        'shipping_method',
        'store_currency_code',
        'store_name',
        'x_forwarded_for',
        'customer_note',
        'total_item_count',
        'customer_gender',
        'base_custbalance_amount',
        'currency_base_id',
        'currency_code',
        'currency_rate',
        'custbalance_amount',
        'is_hold',
        'is_multi_payment',
        'real_order_id',
        'tax_percent',
        'tracking_numbers',
        'hidden_tax_amount',
        'base_hidden_tax_amount',
        'shipping_hidden_tax_amount',
        'base_shipping_hidden_tax_amnt',
        'hidden_tax_invoiced',
        'base_hidden_tax_invoiced',
        'hidden_tax_refunded',
        'base_hidden_tax_refunded',
        'shipping_incl_tax',
        'base_shipping_incl_tax',
        'coupon_rule_name',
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
	public function getState() {
		return $this->state;
	}

	/**
	 * @return mixed
	 */
	public function getStatus() {
		return $this->status;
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
	public function getProtectCode() {
		return $this->protect_code;
	}

	/**
	 * @return mixed
	 */
	public function getShippingDescription() {
		return $this->shipping_description;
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
	public function getBaseDiscountAmount() {
		return $this->base_discount_amount;
	}

	/**
	 * @return mixed
	 */
	public function getBaseDiscountCanceled() {
		return $this->base_discount_canceled;
	}

	/**
	 * @return mixed
	 */
	public function getBaseDiscountInvoiced() {
		return $this->base_discount_invoiced;
	}

	/**
	 * @return mixed
	 */
	public function getBaseDiscountRefunded() {
		return $this->base_discount_refunded;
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
	public function getBaseShippingAmount() {
		return $this->base_shipping_amount;
	}

	/**
	 * @return mixed
	 */
	public function getBaseShippingCanceled() {
		return $this->base_shipping_canceled;
	}

	/**
	 * @return mixed
	 */
	public function getBaseShippingInvoiced() {
		return $this->base_shipping_invoiced;
	}

	/**
	 * @return mixed
	 */
	public function getBaseShippingRefunded() {
		return $this->base_shipping_refunded;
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
	public function getBaseShippingTaxRefunded() {
		return $this->base_shipping_tax_refunded;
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
	public function getBaseSubtotalCanceled() {
		return $this->base_subtotal_canceled;
	}

	/**
	 * @return mixed
	 */
	public function getBaseSubtotalInvoiced() {
		return $this->base_subtotal_invoiced;
	}

	/**
	 * @return mixed
	 */
	public function getBaseSubtotalRefunded() {
		return $this->base_subtotal_refunded;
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
	public function getBaseTaxCanceled() {
		return $this->base_tax_canceled;
	}

	/**
	 * @return mixed
	 */
	public function getBaseTaxInvoiced() {
		return $this->base_tax_invoiced;
	}

	/**
	 * @return mixed
	 */
	public function getBaseTaxRefunded() {
		return $this->base_tax_refunded;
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
	public function getBaseToOrderRate() {
		return $this->base_to_order_rate;
	}

	/**
	 * @return mixed
	 */
	public function getBaseTotalCanceled() {
		return $this->base_total_canceled;
	}

	/**
	 * @return mixed
	 */
	public function getBaseTotalInvoiced() {
		return $this->base_total_invoiced;
	}

	/**
	 * @return mixed
	 */
	public function getBaseTotalInvoicedCost() {
		return $this->base_total_invoiced_cost;
	}

	/**
	 * @return mixed
	 */
	public function getBaseTotalOfflineRefunded() {
		return $this->base_total_offline_refunded;
	}

	/**
	 * @return mixed
	 */
	public function getBaseTotalOnlineRefunded() {
		return $this->base_total_online_refunded;
	}

	/**
	 * @return mixed
	 */
	public function getBaseTotalPaid() {
		return $this->base_total_paid;
	}

	/**
	 * @return mixed
	 */
	public function getBaseTotalQtyOrdered() {
		return $this->base_total_qty_ordered;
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
	public function getDiscountAmount() {
		return $this->discount_amount;
	}

	/**
	 * @return mixed
	 */
	public function getDiscountCanceled() {
		return $this->discount_canceled;
	}

	/**
	 * @return mixed
	 */
	public function getDiscountInvoiced() {
		return $this->discount_invoiced;
	}

	/**
	 * @return mixed
	 */
	public function getDiscountRefunded() {
		return $this->discount_refunded;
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
	public function getShippingCanceled() {
		return $this->shipping_canceled;
	}

	/**
	 * @return mixed
	 */
	public function getShippingInvoiced() {
		return $this->shipping_invoiced;
	}

	/**
	 * @return mixed
	 */
	public function getShippingRefunded() {
		return $this->shipping_refunded;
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
	public function getShippingTaxRefunded() {
		return $this->shipping_tax_refunded;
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
	public function getStoreToOrderRate() {
		return $this->store_to_order_rate;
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
	public function getSubtotalCanceled() {
		return $this->subtotal_canceled;
	}

	/**
	 * @return mixed
	 */
	public function getSubtotalInvoiced() {
		return $this->subtotal_invoiced;
	}

	/**
	 * @return mixed
	 */
	public function getSubtotalRefunded() {
		return $this->subtotal_refunded;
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
	public function getTaxCanceled() {
		return $this->tax_canceled;
	}

	/**
	 * @return mixed
	 */
	public function getTaxInvoiced() {
		return $this->tax_invoiced;
	}

	/**
	 * @return mixed
	 */
	public function getTaxRefunded() {
		return $this->tax_refunded;
	}

	/**
	 * @return mixed
	 */
	public function getTotalCanceled() {
		return $this->total_canceled;
	}

	/**
	 * @return mixed
	 */
	public function getTotalInvoiced() {
		return $this->total_invoiced;
	}

	/**
	 * @return mixed
	 */
	public function getTotalOfflineRefunded() {
		return $this->total_offline_refunded;
	}

	/**
	 * @return mixed
	 */
	public function getTotalOnlineRefunded() {
		return $this->total_online_refunded;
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
	public function getTotalQtyOrdered() {
		return $this->total_qty_ordered;
	}

	/**
	 * @return mixed
	 */
	public function getTotalRefunded() {
		return $this->total_refunded;
	}

	/**
	 * @return mixed
	 */
	public function getCanShipPartially() {
		return $this->can_ship_partially;
	}

	/**
	 * @return mixed
	 */
	public function getCanShipPartiallyItem() {
		return $this->can_ship_partially_item;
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
	public function getCustomerNoteNotify() {
		return $this->customer_note_notify;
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
	public function getCustomerGroupId() {
		return $this->customer_group_id;
	}

	/**
	 * @return mixed
	 */
	public function getEditIncrement() {
		return $this->edit_increment;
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
	public function getForcedShipmentWithInvoice() {
		return $this->forced_shipment_with_invoice;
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
	public function getPaymentAuthExpiration() {
		return $this->payment_auth_expiration;
	}

	/**
	 * @return mixed
	 */
	public function getPaypalIpnCustomerNotified() {
		return $this->paypal_ipn_customer_notified;
	}

	/**
	 * @return mixed
	 */
	public function getQuoteAddressId() {
		return $this->quote_address_id;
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
	public function getShippingAddressId() {
		return $this->shipping_address_id;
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
	public function getAdjustmentPositive() {
		return $this->adjustment_positive;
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
	public function getBaseAdjustmentPositive() {
		return $this->base_adjustment_positive;
	}

	/**
	 * @return mixed
	 */
	public function getBaseShippingDiscountAmount() {
		return $this->base_shipping_discount_amount;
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
	public function getBaseTotalDue() {
		return $this->base_total_due;
	}

	/**
	 * @return mixed
	 */
	public function getPaymentAuthorizationAmount() {
		return $this->payment_authorization_amount;
	}

	/**
	 * @return mixed
	 */
	public function getShippingDiscountAmount() {
		return $this->shipping_discount_amount;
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
	public function getTotalDue() {
		return $this->total_due;
	}

	/**
	 * @return mixed
	 */
	public function getWeight() {
		return $this->weight;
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
	public function getIncrementId() {
		return $this->increment_id;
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
	public function getBaseCurrencyCode() {
		return $this->base_currency_code;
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
	public function getCustomerFirstname() {
		return $this->customer_firstname;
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
	public function getCustomerMiddlename() {
		return $this->customer_middlename;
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
	public function getCustomerSuffix() {
		return $this->customer_suffix;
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
	public function getDiscountDescription() {
		return $this->discount_description;
	}

	/**
	 * @return mixed
	 */
	public function getExtCustomerId() {
		return $this->ext_customer_id;
	}

	/**
	 * @return mixed
	 */
	public function getExtOrderId() {
		return $this->ext_order_id;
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
	public function getHoldBeforeState() {
		return $this->hold_before_state;
	}

	/**
	 * @return mixed
	 */
	public function getHoldBeforeStatus() {
		return $this->hold_before_status;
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
	public function getOriginalIncrementId() {
		return $this->original_increment_id;
	}

	/**
	 * @return mixed
	 */
	public function getRelationChildId() {
		return $this->relation_child_id;
	}

	/**
	 * @return mixed
	 */
	public function getRelationChildRealId() {
		return $this->relation_child_real_id;
	}

	/**
	 * @return mixed
	 */
	public function getRelationParentId() {
		return $this->relation_parent_id;
	}

	/**
	 * @return mixed
	 */
	public function getRelationParentRealId() {
		return $this->relation_parent_real_id;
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
	public function getShippingMethod() {
		return $this->shipping_method;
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
	public function getStoreName() {
		return $this->store_name;
	}

	/**
	 * @return mixed
	 */
	public function getXForwardedFor() {
		return $this->x_forwarded_for;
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
	public function getTotalItemCount() {
		return $this->total_item_count;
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
	public function getBaseCustbalanceAmount() {
		return $this->base_custbalance_amount;
	}

	/**
	 * @return mixed
	 */
	public function getCurrencyBaseId() {
		return $this->currency_base_id;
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
	public function getCurrencyRate() {
		return $this->currency_rate;
	}

	/**
	 * @return mixed
	 */
	public function getCustbalanceAmount() {
		return $this->custbalance_amount;
	}

	/**
	 * @return mixed
	 */
	public function getIsHold() {
		return $this->is_hold;
	}

	/**
	 * @return mixed
	 */
	public function getIsMultiPayment() {
		return $this->is_multi_payment;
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
	public function getTaxPercent() {
		return $this->tax_percent;
	}

	/**
	 * @return mixed
	 */
	public function getTrackingNumbers() {
		return $this->tracking_numbers;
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
	public function getHiddenTaxInvoiced() {
		return $this->hidden_tax_invoiced;
	}

	/**
	 * @return mixed
	 */
	public function getBaseHiddenTaxInvoiced() {
		return $this->base_hidden_tax_invoiced;
	}

	/**
	 * @return mixed
	 */
	public function getHiddenTaxRefunded() {
		return $this->hidden_tax_refunded;
	}

	/**
	 * @return mixed
	 */
	public function getBaseHiddenTaxRefunded() {
		return $this->base_hidden_tax_refunded;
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
	public function getCouponRuleName() {
		return $this->coupon_rule_name;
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
	public function setState($value) {
		$this->state = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStatus($value) {
		$this->status = $value;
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
	public function setProtectCode($value) {
		$this->protect_code = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingDescription($value) {
		$this->shipping_description = $value;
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
	public function setBaseDiscountAmount($value) {
		$this->base_discount_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseDiscountCanceled($value) {
		$this->base_discount_canceled = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseDiscountInvoiced($value) {
		$this->base_discount_invoiced = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseDiscountRefunded($value) {
		$this->base_discount_refunded = $value;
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
	public function setBaseShippingAmount($value) {
		$this->base_shipping_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseShippingCanceled($value) {
		$this->base_shipping_canceled = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseShippingInvoiced($value) {
		$this->base_shipping_invoiced = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseShippingRefunded($value) {
		$this->base_shipping_refunded = $value;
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
	public function setBaseShippingTaxRefunded($value) {
		$this->base_shipping_tax_refunded = $value;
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
	public function setBaseSubtotalCanceled($value) {
		$this->base_subtotal_canceled = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseSubtotalInvoiced($value) {
		$this->base_subtotal_invoiced = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseSubtotalRefunded($value) {
		$this->base_subtotal_refunded = $value;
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
	public function setBaseTaxCanceled($value) {
		$this->base_tax_canceled = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseTaxInvoiced($value) {
		$this->base_tax_invoiced = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseTaxRefunded($value) {
		$this->base_tax_refunded = $value;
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
	public function setBaseToOrderRate($value) {
		$this->base_to_order_rate = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseTotalCanceled($value) {
		$this->base_total_canceled = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseTotalInvoiced($value) {
		$this->base_total_invoiced = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseTotalInvoicedCost($value) {
		$this->base_total_invoiced_cost = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseTotalOfflineRefunded($value) {
		$this->base_total_offline_refunded = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseTotalOnlineRefunded($value) {
		$this->base_total_online_refunded = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseTotalPaid($value) {
		$this->base_total_paid = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseTotalQtyOrdered($value) {
		$this->base_total_qty_ordered = $value;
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
	public function setDiscountAmount($value) {
		$this->discount_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDiscountCanceled($value) {
		$this->discount_canceled = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDiscountInvoiced($value) {
		$this->discount_invoiced = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDiscountRefunded($value) {
		$this->discount_refunded = $value;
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
	public function setShippingCanceled($value) {
		$this->shipping_canceled = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingInvoiced($value) {
		$this->shipping_invoiced = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingRefunded($value) {
		$this->shipping_refunded = $value;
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
	public function setShippingTaxRefunded($value) {
		$this->shipping_tax_refunded = $value;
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
	public function setStoreToOrderRate($value) {
		$this->store_to_order_rate = $value;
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
	public function setSubtotalCanceled($value) {
		$this->subtotal_canceled = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSubtotalInvoiced($value) {
		$this->subtotal_invoiced = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSubtotalRefunded($value) {
		$this->subtotal_refunded = $value;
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
	public function setTaxCanceled($value) {
		$this->tax_canceled = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTaxInvoiced($value) {
		$this->tax_invoiced = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTaxRefunded($value) {
		$this->tax_refunded = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTotalCanceled($value) {
		$this->total_canceled = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTotalInvoiced($value) {
		$this->total_invoiced = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTotalOfflineRefunded($value) {
		$this->total_offline_refunded = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTotalOnlineRefunded($value) {
		$this->total_online_refunded = $value;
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
	public function setTotalQtyOrdered($value) {
		$this->total_qty_ordered = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTotalRefunded($value) {
		$this->total_refunded = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCanShipPartially($value) {
		$this->can_ship_partially = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCanShipPartiallyItem($value) {
		$this->can_ship_partially_item = $value;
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
	public function setCustomerNoteNotify($value) {
		$this->customer_note_notify = $value;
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
	public function setCustomerGroupId($value) {
		$this->customer_group_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEditIncrement($value) {
		$this->edit_increment = $value;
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
	public function setForcedShipmentWithInvoice($value) {
		$this->forced_shipment_with_invoice = $value;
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
	public function setPaymentAuthExpiration($value) {
		$this->payment_auth_expiration = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPaypalIpnCustomerNotified($value) {
		$this->paypal_ipn_customer_notified = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQuoteAddressId($value) {
		$this->quote_address_id = $value;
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
	public function setShippingAddressId($value) {
		$this->shipping_address_id = $value;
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
	public function setAdjustmentPositive($value) {
		$this->adjustment_positive = $value;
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
	public function setBaseAdjustmentPositive($value) {
		$this->base_adjustment_positive = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseShippingDiscountAmount($value) {
		$this->base_shipping_discount_amount = $value;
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
	public function setBaseTotalDue($value) {
		$this->base_total_due = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPaymentAuthorizationAmount($value) {
		$this->payment_authorization_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingDiscountAmount($value) {
		$this->shipping_discount_amount = $value;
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
	public function setTotalDue($value) {
		$this->total_due = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWeight($value) {
		$this->weight = $value;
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
	public function setIncrementId($value) {
		$this->increment_id = $value;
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
	public function setBaseCurrencyCode($value) {
		$this->base_currency_code = $value;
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
	public function setCustomerFirstname($value) {
		$this->customer_firstname = $value;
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
	public function setCustomerMiddlename($value) {
		$this->customer_middlename = $value;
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
	public function setCustomerSuffix($value) {
		$this->customer_suffix = $value;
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
	public function setDiscountDescription($value) {
		$this->discount_description = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setExtCustomerId($value) {
		$this->ext_customer_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setExtOrderId($value) {
		$this->ext_order_id = $value;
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
	public function setHoldBeforeState($value) {
		$this->hold_before_state = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHoldBeforeStatus($value) {
		$this->hold_before_status = $value;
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
	public function setOriginalIncrementId($value) {
		$this->original_increment_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRelationChildId($value) {
		$this->relation_child_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRelationChildRealId($value) {
		$this->relation_child_real_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRelationParentId($value) {
		$this->relation_parent_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRelationParentRealId($value) {
		$this->relation_parent_real_id = $value;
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
	public function setShippingMethod($value) {
		$this->shipping_method = $value;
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
	public function setStoreName($value) {
		$this->store_name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setXForwardedFor($value) {
		$this->x_forwarded_for = $value;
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
	public function setTotalItemCount($value) {
		$this->total_item_count = $value;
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
	public function setBaseCustbalanceAmount($value) {
		$this->base_custbalance_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCurrencyBaseId($value) {
		$this->currency_base_id = $value;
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
	public function setCurrencyRate($value) {
		$this->currency_rate = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustbalanceAmount($value) {
		$this->custbalance_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsHold($value) {
		$this->is_hold = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsMultiPayment($value) {
		$this->is_multi_payment = $value;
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
	public function setTaxPercent($value) {
		$this->tax_percent = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTrackingNumbers($value) {
		$this->tracking_numbers = $value;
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
	public function setHiddenTaxInvoiced($value) {
		$this->hidden_tax_invoiced = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseHiddenTaxInvoiced($value) {
		$this->base_hidden_tax_invoiced = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHiddenTaxRefunded($value) {
		$this->hidden_tax_refunded = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseHiddenTaxRefunded($value) {
		$this->base_hidden_tax_refunded = $value;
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
	public function setCouponRuleName($value) {
		$this->coupon_rule_name = $value;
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