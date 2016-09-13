<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproBuyOrderItem
 */
class M2eproBuyOrderItem extends Model
{
    protected $table = 'm2epro_buy_order_item';

    protected $primaryKey = 'order_item_id';

	public $timestamps = false;

    protected $fillable = [
        'buy_order_item_id',
        'sku',
        'general_id',
        'title',
        'price',
        'tax_amount',
        'qty',
        'qty_shipped',
        'qty_cancelled',
        'currency',
        'product_owed',
        'shipping_owed',
        'commission',
        'shipping_fee',
        'per_item_fee'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getBuyOrderItemId() {
		return $this->buy_order_item_id;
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
	public function getGeneralId() {
		return $this->general_id;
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
	public function getPrice() {
		return $this->price;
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
	public function getQty() {
		return $this->qty;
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
	public function getQtyCancelled() {
		return $this->qty_cancelled;
	}

	/**
	 * @return mixed
	 */
	public function getCurrency() {
		return $this->currency;
	}

	/**
	 * @return mixed
	 */
	public function getProductOwed() {
		return $this->product_owed;
	}

	/**
	 * @return mixed
	 */
	public function getShippingOwed() {
		return $this->shipping_owed;
	}

	/**
	 * @return mixed
	 */
	public function getCommission() {
		return $this->commission;
	}

	/**
	 * @return mixed
	 */
	public function getShippingFee() {
		return $this->shipping_fee;
	}

	/**
	 * @return mixed
	 */
	public function getPerItemFee() {
		return $this->per_item_fee;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setBuyOrderItemId($value) {
		$this->buy_order_item_id = $value;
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
	public function setGeneralId($value) {
		$this->general_id = $value;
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
	public function setPrice($value) {
		$this->price = $value;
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
	public function setQty($value) {
		$this->qty = $value;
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
	public function setQtyCancelled($value) {
		$this->qty_cancelled = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCurrency($value) {
		$this->currency = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductOwed($value) {
		$this->product_owed = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingOwed($value) {
		$this->shipping_owed = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCommission($value) {
		$this->commission = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingFee($value) {
		$this->shipping_fee = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPerItemFee($value) {
		$this->per_item_fee = $value;
		return $this;
	}



}