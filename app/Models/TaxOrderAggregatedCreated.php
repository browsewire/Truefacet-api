<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class TaxOrderAggregatedCreated
 */
class TaxOrderAggregatedCreated extends Model
{
    protected $table = 'tax_order_aggregated_created';

    public $timestamps = false;

    protected $fillable = [
        'period',
        'store_id',
        'code',
        'order_status',
        'percent',
        'orders_count',
        'tax_base_amount_sum'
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
	public function getCode() {
		return $this->code;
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
	public function getPercent() {
		return $this->percent;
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
	public function getTaxBaseAmountSum() {
		return $this->tax_base_amount_sum;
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
	public function setCode($value) {
		$this->code = $value;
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
	public function setPercent($value) {
		$this->percent = $value;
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
	public function setTaxBaseAmountSum($value) {
		$this->tax_base_amount_sum = $value;
		return $this;
	}



}