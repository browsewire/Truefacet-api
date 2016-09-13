<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CustomerpartnerAux
 */
class CustomerpartnerAux extends Model
{
    protected $table = 'customerpartner_aux';

    public $timestamps = true;

    protected $fillable = [
        'product_id',
        'order_id',
        'real_order_id',
        'quantity',
        'percent',
        'amount_earned',
        'amount_owed',
        'cleared_at'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getProductId() {
		return $this->product_id;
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
	public function getRealOrderId() {
		return $this->real_order_id;
	}

	/**
	 * @return mixed
	 */
	public function getQuantity() {
		return $this->quantity;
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
	public function getAmountEarned() {
		return $this->amount_earned;
	}

	/**
	 * @return mixed
	 */
	public function getAmountOwed() {
		return $this->amount_owed;
	}

	/**
	 * @return mixed
	 */
	public function getClearedAt() {
		return $this->cleared_at;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductId($value) {
		$this->product_id = $value;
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
	public function setRealOrderId($value) {
		$this->real_order_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQuantity($value) {
		$this->quantity = $value;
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
	public function setAmountEarned($value) {
		$this->amount_earned = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAmountOwed($value) {
		$this->amount_owed = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setClearedAt($value) {
		$this->cleared_at = $value;
		return $this;
	}



}