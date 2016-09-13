<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesFlatInvoiceItem
 */
class SalesFlatInvoiceItem extends Model
{
    protected $table = 'sales_flat_invoice_item';

    protected $primaryKey = 'entity_id';

	public $timestamps = false;

    protected $fillable = [
        'parent_id',
        'base_price',
        'base_weee_tax_row_disposition',
        'weee_tax_applied_row_amount',
        'base_weee_tax_applied_amount',
        'tax_amount',
        'base_row_total',
        'discount_amount',
        'row_total',
        'weee_tax_row_disposition',
        'base_discount_amount',
        'base_weee_tax_disposition',
        'price_incl_tax',
        'weee_tax_applied_amount',
        'base_tax_amount',
        'base_price_incl_tax',
        'qty',
        'weee_tax_disposition',
        'base_cost',
        'base_weee_tax_applied_row_amnt',
        'price',
        'base_row_total_incl_tax',
        'row_total_incl_tax',
        'product_id',
        'order_item_id',
        'additional_data',
        'description',
        'weee_tax_applied',
        'sku',
        'name',
        'shipment_id',
        'hidden_tax_amount',
        'base_hidden_tax_amount'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getParentId() {
		return $this->parent_id;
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
	public function getBaseWeeeTaxRowDisposition() {
		return $this->base_weee_tax_row_disposition;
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
	public function getTaxAmount() {
		return $this->tax_amount;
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
	public function getDiscountAmount() {
		return $this->discount_amount;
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
	public function getWeeeTaxRowDisposition() {
		return $this->weee_tax_row_disposition;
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
	public function getBaseWeeeTaxDisposition() {
		return $this->base_weee_tax_disposition;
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
	public function getWeeeTaxAppliedAmount() {
		return $this->weee_tax_applied_amount;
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
	public function getBasePriceInclTax() {
		return $this->base_price_incl_tax;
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
	public function getWeeeTaxDisposition() {
		return $this->weee_tax_disposition;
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
	public function getBaseWeeeTaxAppliedRowAmnt() {
		return $this->base_weee_tax_applied_row_amnt;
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
	public function getBaseRowTotalInclTax() {
		return $this->base_row_total_incl_tax;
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
	public function getProductId() {
		return $this->product_id;
	}

	/**
	 * @return mixed
	 */
	public function getOrderItemId() {
		return $this->order_item_id;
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
	public function getDescription() {
		return $this->description;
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
	public function getShipmentId() {
		return $this->shipment_id;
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
	public function setParentId($value) {
		$this->parent_id = $value;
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
	public function setBaseWeeeTaxRowDisposition($value) {
		$this->base_weee_tax_row_disposition = $value;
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
	public function setTaxAmount($value) {
		$this->tax_amount = $value;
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
	public function setDiscountAmount($value) {
		$this->discount_amount = $value;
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
	public function setWeeeTaxRowDisposition($value) {
		$this->weee_tax_row_disposition = $value;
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
	public function setBaseWeeeTaxDisposition($value) {
		$this->base_weee_tax_disposition = $value;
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
	public function setWeeeTaxAppliedAmount($value) {
		$this->weee_tax_applied_amount = $value;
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
	public function setBasePriceInclTax($value) {
		$this->base_price_incl_tax = $value;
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
	public function setWeeeTaxDisposition($value) {
		$this->weee_tax_disposition = $value;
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
	public function setBaseWeeeTaxAppliedRowAmnt($value) {
		$this->base_weee_tax_applied_row_amnt = $value;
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
	public function setBaseRowTotalInclTax($value) {
		$this->base_row_total_incl_tax = $value;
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
	public function setProductId($value) {
		$this->product_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOrderItemId($value) {
		$this->order_item_id = $value;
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
	public function setDescription($value) {
		$this->description = $value;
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
	public function setShipmentId($value) {
		$this->shipment_id = $value;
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