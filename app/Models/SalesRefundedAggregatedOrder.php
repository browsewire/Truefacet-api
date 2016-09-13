<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesRefundedAggregatedOrder
 */
class SalesRefundedAggregatedOrder extends Model
{
    protected $table = 'sales_refunded_aggregated_order';

    public $timestamps = false;

    protected $fillable = [
        'period',
        'store_id',
        'order_status',
        'orders_count',
        'refunded',
        'online_refunded',
        'offline_refunded'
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
	public function getRefunded() {
		return $this->refunded;
	}

	/**
	 * @return mixed
	 */
	public function getOnlineRefunded() {
		return $this->online_refunded;
	}

	/**
	 * @return mixed
	 */
	public function getOfflineRefunded() {
		return $this->offline_refunded;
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
	public function setRefunded($value) {
		$this->refunded = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOnlineRefunded($value) {
		$this->online_refunded = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOfflineRefunded($value) {
		$this->offline_refunded = $value;
		return $this;
	}



}