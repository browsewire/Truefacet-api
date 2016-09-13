<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesFlatShipmentGrid
 */
class SalesFlatShipmentGrid extends Model
{
    protected $table = 'sales_flat_shipment_grid';

    protected $primaryKey = 'entity_id';

	public $timestamps = true;

    protected $fillable = [
        'store_id',
        'total_qty',
        'order_id',
        'shipment_status',
        'increment_id',
        'order_increment_id',
        'order_created_at',
        'shipping_name'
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
	public function getTotalQty() {
		return $this->total_qty;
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
	public function getShippingName() {
		return $this->shipping_name;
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
	public function setTotalQty($value) {
		$this->total_qty = $value;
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
	public function setShippingName($value) {
		$this->shipping_name = $value;
		return $this;
	}



}