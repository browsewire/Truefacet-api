<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesFlatQuoteItem
 */
class SalesFlatQuoteItem extends Model
{
    protected $table = 'sales_flat_quote_item';

    protected $primaryKey = 'item_id';

	public $timestamps = true;

    protected $fillable = [
        'quote_id',
        'product_id',
        'store_id',
        'parent_item_id',
        'is_virtual',
        'sku',
        'name',
        'description',
        'applied_rule_ids',
        'additional_data',
        'free_shipping',
        'is_qty_decimal',
        'no_discount',
        'weight',
        'qty',
        'price',
        'base_price',
        'custom_price',
        'discount_percent',
        'discount_amount',
        'base_discount_amount',
        'tax_percent',
        'tax_amount',
        'base_tax_amount',
        'row_total',
        'base_row_total',
        'row_total_with_discount',
        'row_weight',
        'product_type',
        'base_tax_before_discount',
        'tax_before_discount',
        'original_custom_price',
        'gift_message_id',
        'weee_tax_applied',
        'weee_tax_applied_amount',
        'weee_tax_applied_row_amount',
        'base_weee_tax_applied_amount',
        'base_weee_tax_applied_row_amnt',
        'weee_tax_disposition',
        'weee_tax_row_disposition',
        'base_weee_tax_disposition',
        'base_weee_tax_row_disposition',
        'redirect_url',
        'base_cost',
        'price_incl_tax',
        'base_price_incl_tax',
        'row_total_incl_tax',
        'base_row_total_incl_tax',
        'hidden_tax_amount',
        'base_hidden_tax_amount',
        'rewardpoints_gathered',
        'rewardpoints_used',
        'rewardpoints_catalog_rule_text',
        'rewardpoints_gathered_float'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getQuoteId() {
		return $this->quote_id;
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
	public function getStoreId() {
		return $this->store_id;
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
	public function getWeight() {
		return $this->weight;
	}

	/**
	 * @return mixed
	 */
	public function getQty() {
		return $this->qty;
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
	public function getCustomPrice() {
		return $this->custom_price;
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
	public function getRowTotalWithDiscount() {
		return $this->row_total_with_discount;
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
	public function getProductType() {
		return $this->product_type;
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
	public function getOriginalCustomPrice() {
		return $this->original_custom_price;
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
	public function getRedirectUrl() {
		return $this->redirect_url;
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
	public function setProductId($value) {
		$this->product_id = $value;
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
	public function setParentItemId($value) {
		$this->parent_item_id = $value;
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
	public function setWeight($value) {
		$this->weight = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQty($value) {
		$this->qty = $value;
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
	public function setCustomPrice($value) {
		$this->custom_price = $value;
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
	public function setRowTotalWithDiscount($value) {
		$this->row_total_with_discount = $value;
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
	public function setProductType($value) {
		$this->product_type = $value;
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
	public function setOriginalCustomPrice($value) {
		$this->original_custom_price = $value;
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
	public function setRedirectUrl($value) {
		$this->redirect_url = $value;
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



}