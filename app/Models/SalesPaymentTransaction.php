<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesPaymentTransaction
 */
class SalesPaymentTransaction extends Model
{
    protected $table = 'sales_payment_transaction';

    protected $primaryKey = 'transaction_id';

	public $timestamps = true;

    protected $fillable = [
        'parent_id',
        'order_id',
        'payment_id',
        'txn_id',
        'parent_txn_id',
        'txn_type',
        'is_closed',
        'additional_information'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getParentId() {
		return $this->parent_id;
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
	public function getPaymentId() {
		return $this->payment_id;
	}

	/**
	 * @return mixed
	 */
	public function getTxnId() {
		return $this->txn_id;
	}

	/**
	 * @return mixed
	 */
	public function getParentTxnId() {
		return $this->parent_txn_id;
	}

	/**
	 * @return mixed
	 */
	public function getTxnType() {
		return $this->txn_type;
	}

	/**
	 * @return mixed
	 */
	public function getIsClosed() {
		return $this->is_closed;
	}

	/**
	 * @return mixed
	 */
	public function getAdditionalInformation() {
		return $this->additional_information;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setParentId($value) {
		$this->parent_id = $value;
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
	public function setPaymentId($value) {
		$this->payment_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTxnId($value) {
		$this->txn_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setParentTxnId($value) {
		$this->parent_txn_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTxnType($value) {
		$this->txn_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsClosed($value) {
		$this->is_closed = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAdditionalInformation($value) {
		$this->additional_information = $value;
		return $this;
	}



}