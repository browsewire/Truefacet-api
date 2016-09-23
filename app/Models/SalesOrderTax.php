<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesOrderTax
 */
class SalesOrderTax extends Model
{
    protected $table = 'sales_order_tax';

    protected $primaryKey = 'tax_id';

	public $timestamps = false;

    protected $fillable = [
        'order_id',
        'code',
        'title',
        'percent',
        'amount',
        'priority',
        'position',
        'base_amount',
        'process',
        'base_real_amount',
        'hidden'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getOrderId() {
		return $this->order_id;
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
	public function getTitle() {
		return $this->title;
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
	public function getAmount() {
		return $this->amount;
	}

	/**
	 * @return mixed
	 */
	public function getPriority() {
		return $this->priority;
	}

	/**
	 * @return mixed
	 */
	public function getPosition() {
		return $this->position;
	}

	/**
	 * @return mixed
	 */
	public function getBaseAmount() {
		return $this->base_amount;
	}

	/**
	 * @return mixed
	 */
	public function getProcess() {
		return $this->process;
	}

	/**
	 * @return mixed
	 */
	public function getBaseRealAmount() {
		return $this->base_real_amount;
	}

	/**
	 * @return mixed
	 */
	public function getHiddenCol() {
		return $this->hidden;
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
	public function setCode($value) {
		$this->code = $value;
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
	public function setPercent($value) {
		$this->percent = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAmount($value) {
		$this->amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPriority($value) {
		$this->priority = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPosition($value) {
		$this->position = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseAmount($value) {
		$this->base_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProcess($value) {
		$this->process = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBaseRealAmount($value) {
		$this->base_real_amount = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHiddenCol($value) {
		$this->hidden = $value;
		return $this;
	}



}