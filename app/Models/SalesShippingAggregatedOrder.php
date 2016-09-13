<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesShippingAggregatedOrder
 */
class SalesShippingAggregatedOrder extends Model
{
    protected $table = 'sales_shipping_aggregated_order';

    public $timestamps = false;

    protected $fillable = [
        'period',
        'store_id',
        'order_status',
        'shipping_description',
        'orders_count',
        'total_shipping',
        'total_shipping_actual'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getPeriod() {
		return $this->period;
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
	public function getOrderStatus() {
		return $this->order_status;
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
	public function getOrdersCount() {
		return $this->orders_count;
	}

	/**
	 * @return mixed
	 */
	public function getTotalShipping() {
		return $this->total_shipping;
	}

	/**
	 * @return mixed
	 */
	public function getTotalShippingActual() {
		return $this->total_shipping_actual;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setPeriod($value) {
		$this->period = $value;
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
	public function setOrderStatus($value) {
		$this->order_status = $value;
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
	public function setOrdersCount($value) {
		$this->orders_count = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTotalShipping($value) {
		$this->total_shipping = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTotalShippingActual($value) {
		$this->total_shipping_actual = $value;
		return $this;
	}



}