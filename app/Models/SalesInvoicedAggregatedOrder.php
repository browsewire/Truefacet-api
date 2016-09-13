<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesInvoicedAggregatedOrder
 */
class SalesInvoicedAggregatedOrder extends Model
{
    protected $table = 'sales_invoiced_aggregated_order';

    public $timestamps = false;

    protected $fillable = [
        'period',
        'store_id',
        'order_status',
        'orders_count',
        'orders_invoiced',
        'invoiced',
        'invoiced_captured',
        'invoiced_not_captured'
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
	public function getOrdersCount() {
		return $this->orders_count;
	}

	/**
	 * @return mixed
	 */
	public function getOrdersInvoiced() {
		return $this->orders_invoiced;
	}

	/**
	 * @return mixed
	 */
	public function getInvoiced() {
		return $this->invoiced;
	}

	/**
	 * @return mixed
	 */
	public function getInvoicedCaptured() {
		return $this->invoiced_captured;
	}

	/**
	 * @return mixed
	 */
	public function getInvoicedNotCaptured() {
		return $this->invoiced_not_captured;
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
	public function setOrdersCount($value) {
		$this->orders_count = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOrdersInvoiced($value) {
		$this->orders_invoiced = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setInvoiced($value) {
		$this->invoiced = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setInvoicedCaptured($value) {
		$this->invoiced_captured = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setInvoicedNotCaptured($value) {
		$this->invoiced_not_captured = $value;
		return $this;
	}



}