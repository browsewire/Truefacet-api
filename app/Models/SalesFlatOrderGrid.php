<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesFlatOrderGrid
 */
class SalesFlatOrderGrid extends Model
{
    protected $table = 'sales_flat_order_grid';

    protected $primaryKey = 'entity_id';

	public $timestamps = true;

    protected $fillable = [
        'status',
        'store_id',
        'store_name',
        'customer_id',
        'base_grand_total',
        'base_total_paid',
        'grand_total',
        'total_paid',
        'increment_id',
        'base_currency_code',
        'order_currency_code',
        'shipping_name',
        'billing_name'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getStatus() {
		return $this->status;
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
	public function getStoreName() {
		return $this->store_name;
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
	public function getBaseGrandTotal() {
		return $this->base_grand_total;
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
	public function getGrandTotal() {
		return $this->grand_total;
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
	public function getIncrementId() {
		return $this->increment_id;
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
	public function getOrderCurrencyCode() {
		return $this->order_currency_code;
	}

	/**
	 * @return mixed
	 */
	public function getShippingName() {
		return $this->shipping_name;
	}

	/**
	 * @return mixed
	 */
	public function getBillingName() {
		return $this->billing_name;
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
	public function setStoreId($value) {
		$this->store_id = $value;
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
	public function setCustomerId($value) {
		$this->customer_id = $value;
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
	public function setBaseTotalPaid($value) {
		$this->base_total_paid = $value;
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
	public function setTotalPaid($value) {
		$this->total_paid = $value;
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
	public function setBaseCurrencyCode($value) {
		$this->base_currency_code = $value;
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
	public function setShippingName($value) {
		$this->shipping_name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBillingName($value) {
		$this->billing_name = $value;
		return $this;
	}



}