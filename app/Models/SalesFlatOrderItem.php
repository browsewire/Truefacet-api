<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesFlatOrderItem
 */
class SalesFlatOrderItem extends Model
{
    protected $table = 'sales_flat_order_item';

    protected $primaryKey = 'item_id';

	public $timestamps = true;

    protected $fillable = [
        'order_id',
        'parent_item_id',
        'quote_item_id',
        'store_id',
        'product_id',
        'product_type',
        'product_options',
        'weight',
        'is_virtual',
        'sku',
        'name',
        'description',
        'applied_rule_ids',
        'additional_data',
        'free_shipping',
        'is_qty_decimal',
        'no_discount',
        'qty_backordered',
        'qty_canceled',
        'qty_invoiced',
        'qty_ordered',
        'qty_refunded',
        'qty_shipped',
        'base_cost',
        'price',
        'base_price',
        'original_price',
        'base_original_price',
        'tax_percent',
        'tax_amount',
        'base_tax_amount',
        'tax_invoiced',
        'base_tax_invoiced',
        'discount_percent',
        'discount_amount',
        'base_discount_amount',
        'discount_invoiced',
        'base_discount_invoiced',
        'amount_refunded',
        'base_amount_refunded',
        'row_total',
        'base_row_total',
        'row_invoiced',
        'base_row_invoiced',
        'row_weight',
        'gift_message_id',
        'gift_message_available',
        'base_tax_before_discount',
        'tax_before_discount',
        'weee_tax_applied',
        'weee_tax_applied_amount',
        'weee_tax_applied_row_amount',
        'base_weee_tax_applied_amount',
        'base_weee_tax_applied_row_amnt',
        'weee_tax_disposition',
        'weee_tax_row_disposition',
        'base_weee_tax_disposition',
        'base_weee_tax_row_disposition',
        'ext_order_item_id',
        'locked_do_invoice',
        'locked_do_ship',
        'price_incl_tax',
        'base_price_incl_tax',
        'row_total_incl_tax',
        'base_row_total_incl_tax',
        'hidden_tax_amount',
        'base_hidden_tax_amount',
        'hidden_tax_invoiced',
        'base_hidden_tax_invoiced',
        'hidden_tax_refunded',
        'base_hidden_tax_refunded',
        'is_nominal',
        'tax_canceled',
        'hidden_tax_canceled',
        'tax_refunded',
        'base_tax_refunded',
        'discount_refunded',
        'base_discount_refunded',
        'rewardpoints_gathered',
        'rewardpoints_used',
        'rewardpoints_catalog_rule_text',
        'rewardpoints_gathered_float',
        'certificate_timestamp',
        'certificate_flag'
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
	public function getParentItemId() {
		return $this->parent_item_id;
	}

	/**
	 * @return mixed
	 */
	public function getQuoteItemId() {
		return $this->quote_item_id;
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
	public function getProductId() {
		return $this->product_id;
	}

	/**
	 * @return mixed
	 */
	public function getProductType() {
		return $this->product_type;
	}

	/**
	 * @return mixed
	 */
	public function getProductOptions() {
		return $this->product_options;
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
	public function getIsVirtual() {
		return $this->is_virtual;
	}

	/**
	 * @return mixed
	 */
	public function getSku() {
		return $this->sku;
	}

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
	public function getAppliedRuleIds() {
		return $this->applied_rule_ids;
	}

	/**
	 * @return mixed
	 */
	public function getAdditionalData() {
		return $this->additional_data;
	}

	/**
	 * @return mixed
	 */
	public function getFreeShipping() {
		return $this->free_shipping;
	}

	/**
	 * @return mixed
	 */
	public function getIsQtyDecimal() {
		return $this->is_qty_decimal;
	}

	/**
	 * @return mixed
	 */
	public function getNoDiscount() {
		return $this->no_discount;
	}

	/**
	 * @return mixed
	 */
	public function getQtyBackordered() {
		return $this->qty_backordered;
	}

	/**
	 * @return mixed
	 */
	public function getQtyCanceled() {
		return $this->qty_canceled;
	}

	/**
	 * @return mixed
	 */
	public function getQtyInvoiced() {
		return $this->qty_invoiced;
	}

	/**
	 * @return mixed
	 */
	public function getQtyOrdered() {
		return $this->qty_ordered;
	}

	/**
	 * @return mixed
	 */
	public function getQtyRefunded() {
		return $this->qty_refunded;
	}

	/**
	 * @return mixed
	 */
	public function getQtyShipped() {
		return $this->qty_shipped;
	}

	/**
	 * @return mixed
	 */
	public function getBaseCost() {
		return $this->base_cost;
	}

	/**
	 * @return mixed
	 */
	public function getPrice() {
		return $this->price;
	}

	/**
	 * @return mixed
	 */
	public function getBasePrice() {
		return $this->base_price;
	}

	/**
	 * @return mixed
	 */
	public function getOriginalPrice() {
		return $this->original_price;
	}

	/**
	 * @return mixed
	 */
	public function getBaseOriginalPrice() {
		return $this->base_original_price;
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
	public function getTaxInvoiced() {
		return $this->tax_invoiced;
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
	public function getDiscountPercent() {
		return $this->discount_percent;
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
	public function getBaseDiscountAmount() {
		return $this->base_discount_amount;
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
	public function getBaseDiscountInvoiced() {
		return $this->base_discount_invoiced;
	}

	/**
	 * @return mixed
	 */
	public function getAmountRefunded() {
		return $this->amount_refunded;
	}

	/**
	 * @return mixed
	 */
	public function getBaseAmountRefunded() {
		return $this->base_amount_refunded;
	}

	/**
	 * @return mixed
	 */
	public function getRowTotal() {
		return $this->row_total;
	}

	/**
	 * @return mixed
	 */
	public function getBaseRowTotal() {
		return $this->base_row_total;
	}

	/**
	 * @return mixed
	 */
	public function getRowInvoiced() {
		return $this->row_invoiced;
	}

	/**
	 * @return mixed
	 */
	public function getBaseRowInvoiced() {
		return $this->base_row_invoiced;
	}

	/**
	 * @return mixed
	 */
	public function getRowWeight() {
		return $this->row_weight;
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
	public function getGiftMessageAvailable() {
		return $this->gift_message_available;
	}

	/**
	 * @return mixed
	 */
	public function getBaseTaxBeforeDiscount() {
		return $this->base_tax_before_discount;
	}

	/**
	 * @return mixed
	 */
	public function getTaxBeforeDiscount() {
		return $this->tax_before_discount;
	}

	/**
	 * @return mixed
	 */
	public function getWeeeTaxApplied() {
		return $this->weee_tax_applied;
	}

	/**
	 * @return mixed
	 */
	public function getWeeeTaxAppliedAmount() {
		return $this->weee_tax_applied_amount;
	}

	/**
	 * @return mixed
	 */
	public function getWeeeTaxAppliedRowAmount() {
		return $this->weee_tax_applied_row_amount;
	}

	/**
	 * @return mixed
	 */
	public function getBaseWeeeTaxAppliedAmount() {
		return $this->base_weee_tax_applied_amount;
	}

	/**
	 * @return mixed
	 */
	public function getBaseWeeeTaxAppliedRowAmnt() {
		return $this->base_weee_tax_applied_row_amnt;
	}

	/**
	 * @return mixed
	 */
	public function getWeeeTaxDisposition() {
		return $this->weee_tax_disposition;
	}

	/**
	 * @return mixed
	 */
	public function getWeeeTaxRowDisposition() {
		return $this->weee_tax_row_disposition;
	}

	/**
	 * @return mixed
	 */
	public function getBaseWeeeTaxDisposition() {
		return $this->base_weee_tax_disposition;
	}

	/**
	 * @return mixed
	 */
	public function getBaseWeeeTaxRowDisposition() {
		return $this->base_weee_tax_row_disposition;
	}

	/**
	 * @return mixed
	 */
	public function getExtOrderItemId() {
		return $this->ext_order_item_id;
	}

	/**
	 * @return mixed
	 */
	public function getLockedDoInvoice() {
		return $this->locked_do_invoice;
	}

	/**
	 * @return mixed
	 */
	public function getLockedDoShip() {
		return $this->locked_do_ship;
	}

	/**
	 * @return mixed
	 */
	public function getPriceInclTax() {
		return $this->price_incl_tax;
	}

	/**
	 * @return mixed
	 */
	public function getBasePriceInclTax() {
		return $this->base_price_incl_tax;
	}

	/**
	 * @return mixed
	 */
	public function getRowTotalInclTax() {
		return $this->row_total_incl_tax;
	}

	/**
	 * @return mixed
	 */
	public function getBaseRowTotalInclTax() {
		return $this->base_row_total_incl_tax;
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
	public function getIsNominal() {
		return $this->is_nominal;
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
	public function getHiddenTaxCanceled() {
		return $this->hidden_tax_canceled;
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
	public function getBaseTaxRefunded() {
		return $this->base_tax_refunded;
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
	public function getBaseDiscountRefunded() {
		return $this->base_discount_refunded;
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
	public function getRewardpointsUsed() {
		return $this->rewardpoints_used;
	}

	/**
	 * @return mixed
	 */
	public function getRewardpointsCatalogRuleText() {
		return $this->rewardpoints_catalog_rule_text;
	}

	/**
	 * @return mixed
	 */
	public function getRewardpointsGatheredFloat() {
		return $this->rewardpoints_gathered_float;
	}

	/**
	 * @return mixed
	 */
	public function getCertificateTimestamp() {
		return $this->certificate_timestamp;
	}

	/**
	 * @return mixed
	 */
	public function getCertificateFlag() {
		return $this->certificate_flag;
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
	public function setParentItemId($value) {
		$this->parent_item_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQuoteItemId($value) {
		$this->quote_item_id = $value;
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
	public function setProductId($value) {
		$this->product_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductType($value) {
		$this->product_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductOptions($value) {
		$this->product_options = $value;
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
	public function setIsVirtual($value) {
		$this->is_virtual = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSku($value) {
		$this->sku = $value;
		return $this;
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
	public function setAppliedRuleIds($value) {
		$this->applied_rule_ids = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAdditionalData($value) {
		$this->additional_data = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFreeShipping($value) {
		$this->free_shipping = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsQtyDecimal($value) {
		$this->is_qty_decimal = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNoDiscount($value) {
		$this->no_discount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQtyBackordered($value) {
		$this->qty_backordered = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQtyCanceled($value) {
		$this->qty_canceled = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQtyInvoiced($value) {
		$this->qty_invoiced = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQtyOrdered($value) {
		$this->qty_ordered = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQtyRefunded($value) {
		$this->qty_refunded = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQtyShipped($value) {
		$this->qty_shipped = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseCost($value) {
		$this->base_cost = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPrice($value) {
		$this->price = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBasePrice($value) {
		$this->base_price = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOriginalPrice($value) {
		$this->original_price = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseOriginalPrice($value) {
		$this->base_original_price = $value;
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
	public function setTaxInvoiced($value) {
		$this->tax_invoiced = $value;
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
	public function setDiscountPercent($value) {
		$this->discount_percent = $value;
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
	public function setBaseDiscountAmount($value) {
		$this->base_discount_amount = $value;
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
	public function setBaseDiscountInvoiced($value) {
		$this->base_discount_invoiced = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAmountRefunded($value) {
		$this->amount_refunded = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseAmountRefunded($value) {
		$this->base_amount_refunded = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRowTotal($value) {
		$this->row_total = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseRowTotal($value) {
		$this->base_row_total = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRowInvoiced($value) {
		$this->row_invoiced = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseRowInvoiced($value) {
		$this->base_row_invoiced = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRowWeight($value) {
		$this->row_weight = $value;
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
	public function setGiftMessageAvailable($value) {
		$this->gift_message_available = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseTaxBeforeDiscount($value) {
		$this->base_tax_before_discount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTaxBeforeDiscount($value) {
		$this->tax_before_discount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWeeeTaxApplied($value) {
		$this->weee_tax_applied = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWeeeTaxAppliedAmount($value) {
		$this->weee_tax_applied_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWeeeTaxAppliedRowAmount($value) {
		$this->weee_tax_applied_row_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseWeeeTaxAppliedAmount($value) {
		$this->base_weee_tax_applied_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseWeeeTaxAppliedRowAmnt($value) {
		$this->base_weee_tax_applied_row_amnt = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWeeeTaxDisposition($value) {
		$this->weee_tax_disposition = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWeeeTaxRowDisposition($value) {
		$this->weee_tax_row_disposition = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseWeeeTaxDisposition($value) {
		$this->base_weee_tax_disposition = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseWeeeTaxRowDisposition($value) {
		$this->base_weee_tax_row_disposition = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setExtOrderItemId($value) {
		$this->ext_order_item_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLockedDoInvoice($value) {
		$this->locked_do_invoice = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLockedDoShip($value) {
		$this->locked_do_ship = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPriceInclTax($value) {
		$this->price_incl_tax = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBasePriceInclTax($value) {
		$this->base_price_incl_tax = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRowTotalInclTax($value) {
		$this->row_total_incl_tax = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseRowTotalInclTax($value) {
		$this->base_row_total_incl_tax = $value;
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
	public function setIsNominal($value) {
		$this->is_nominal = $value;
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
	public function setHiddenTaxCanceled($value) {
		$this->hidden_tax_canceled = $value;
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
	public function setBaseTaxRefunded($value) {
		$this->base_tax_refunded = $value;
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
	public function setBaseDiscountRefunded($value) {
		$this->base_discount_refunded = $value;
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
	public function setRewardpointsUsed($value) {
		$this->rewardpoints_used = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRewardpointsCatalogRuleText($value) {
		$this->rewardpoints_catalog_rule_text = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRewardpointsGatheredFloat($value) {
		$this->rewardpoints_gathered_float = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCertificateTimestamp($value) {
		$this->certificate_timestamp = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCertificateFlag($value) {
		$this->certificate_flag = $value;
		return $this;
	}



}