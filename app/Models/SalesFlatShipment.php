<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesFlatShipment
 */
class SalesFlatShipment extends Model
{
    protected $table = 'sales_flat_shipment';

    protected $primaryKey = 'entity_id';

	public $timestamps = true;

    protected $fillable = [
        'store_id',
        'total_weight',
        'total_qty',
        'email_sent',
        'order_id',
        'customer_id',
        'shipping_address_id',
        'billing_address_id',
        'shipment_status',
        'increment_id',
        'packages',
        'shipping_label'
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
	public function getTotalWeight() {
		return $this->total_weight;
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
	public function getEmailSent() {
		return $this->email_sent;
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
	public function getCustomerId() {
		return $this->customer_id;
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
	public function getShipmentStatus() {
		return $this->shipment_status;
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
	public function getPackages() {
		return $this->packages;
	}

	/**
	 * @return mixed
	 */
	public function getShippingLabel() {
		return $this->shipping_label;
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
	public function setTotalWeight($value) {
		$this->total_weight = $value;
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
	public function setEmailSent($value) {
		$this->email_sent = $value;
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
	public function setCustomerId($value) {
		$this->customer_id = $value;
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
	public function setShipmentStatus($value) {
		$this->shipment_status = $value;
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
	public function setPackages($value) {
		$this->packages = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingLabel($value) {
		$this->shipping_label = $value;
		return $this;
	}



}