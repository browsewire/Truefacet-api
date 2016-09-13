<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesFlatQuoteAddressItem
 */
class SalesFlatQuoteAddressItem extends Model
{
    protected $table = 'sales_flat_quote_address_item';

    protected $primaryKey = 'address_item_id';

	public $timestamps = true;

    protected $fillable = [
        'parent_item_id',
        'quote_address_id',
        'quote_item_id',
        'applied_rule_ids',
        'additional_data',
        'weight',
        'qty',
        'discount_amount',
        'tax_amount',
        'row_total',
        'base_row_total',
        'row_total_with_discount',
        'base_discount_amount',
        'base_tax_amount',
        'row_weight',
        'gift_message_id',
        'base_cost',
        'product_id',
        'super_product_id',
        'parent_product_id',
        'sku',
        'image',
        'name',
        'description',
        'free_shipping',
        'is_qty_decimal',
        'price',
        'discount_percent',
        'no_discount',
        'tax_percent',
        'base_price',
        'price_incl_tax',
        'base_price_incl_tax',
        'row_total_incl_tax',
        'base_row_total_incl_tax',
        'hidden_tax_amount',
        'base_hidden_tax_amount'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getParentItemId() {
		return $this->parent_item_id;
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
	public function getQuoteItemId() {
		return $this->quote_item_id;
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
	public function getDiscountAmount() {
		return $this->discount_amount;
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
	public function getBaseDiscountAmount() {
		return $this->base_discount_amount;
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
	public function getBaseCost() {
		return $this->base_cost;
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
	public function getSuperProductId() {
		return $this->super_product_id;
	}

	/**
	 * @return mixed
	 */
	public function getParentProductId() {
		return $this->parent_product_id;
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
	public function getImage() {
		return $this->image;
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
	public function getPrice() {
		return $this->price;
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
	public function getNoDiscount() {
		return $this->no_discount;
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
	public function getBasePrice() {
		return $this->base_price;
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
	public function setQuoteAddressId($value) {
		$this->quote_address_id = $value;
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
	public function setDiscountAmount($value) {
		$this->discount_amount = $value;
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
	public function setBaseDiscountAmount($value) {
		$this->base_discount_amount = $value;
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
	public function setBaseCost($value) {
		$this->base_cost = $value;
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
	public function setSuperProductId($value) {
		$this->super_product_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setParentProductId($value) {
		$this->parent_product_id = $value;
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
	public function setImage($value) {
		$this->image = $value;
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
	public function setPrice($value) {
		$this->price = $value;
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
	public function setNoDiscount($value) {
		$this->no_discount = $value;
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
	public function setBasePrice($value) {
		$this->base_price = $value;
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



}