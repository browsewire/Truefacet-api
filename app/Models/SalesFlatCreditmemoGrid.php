<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesFlatCreditmemoGrid
 */
class SalesFlatCreditmemoGrid extends Model
{
    protected $table = 'sales_flat_creditmemo_grid';

    protected $primaryKey = 'entity_id';

	public $timestamps = true;

    protected $fillable = [
        'store_id',
        'store_to_order_rate',
        'base_to_order_rate',
        'grand_total',
        'store_to_base_rate',
        'base_to_global_rate',
        'base_grand_total',
        'order_id',
        'creditmemo_status',
        'state',
        'invoice_id',
        'store_currency_code',
        'order_currency_code',
        'base_currency_code',
        'global_currency_code',
        'increment_id',
        'order_increment_id',
        'order_created_at',
        'billing_name'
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
	public function getStoreToOrderRate() {
		return $this->store_to_order_rate;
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
	public function getBaseGrandTotal() {
		return $this->base_grand_total;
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
	public function getInvoiceId() {
		return $this->invoice_id;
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
	public function getIncrementId() {
		return $this->increment_id;
	}

	/**
	 * @return mixed
	 */
	public function getOrderIncrementId() {
		return $this->order_increment_id;
	}

	/**
	 * @return mixed
	 */
	public function getOrderCreatedAt() {
		return $this->order_created_at;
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
	public function setStoreId($value) {
		$this->store_id = $value;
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
	public function setBaseGrandTotal($value) {
		$this->base_grand_total = $value;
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
	public function setInvoiceId($value) {
		$this->invoice_id = $value;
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
	public function setIncrementId($value) {
		$this->increment_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOrderIncrementId($value) {
		$this->order_increment_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOrderCreatedAt($value) {
		$this->order_created_at = $value;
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