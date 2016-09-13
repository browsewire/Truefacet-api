<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproEbayOrderExternalTransaction
 */
class M2eproEbayOrderExternalTransaction extends Model
{
    protected $table = 'm2epro_ebay_order_external_transaction';

    public $timestamps = false;

    protected $fillable = [
        'order_id',
        'transaction_id',
        'fee',
        'sum',
        'is_refund',
        'transaction_date',
        'update_date',
        'create_date'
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
	public function getTransactionId() {
		return $this->transaction_id;
	}

	/**
	 * @return mixed
	 */
	public function getFee() {
		return $this->fee;
	}

	/**
	 * @return mixed
	 */
	public function getSum() {
		return $this->sum;
	}

	/**
	 * @return mixed
	 */
	public function getIsRefund() {
		return $this->is_refund;
	}

	/**
	 * @return mixed
	 */
	public function getTransactionDate() {
		return $this->transaction_date;
	}

	/**
	 * @return mixed
	 */
	public function getUpdateDate() {
		return $this->update_date;
	}

	/**
	 * @return mixed
	 */
	public function getCreateDate() {
		return $this->create_date;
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
	public function setTransactionId($value) {
		$this->transaction_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFee($value) {
		$this->fee = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSum($value) {
		$this->sum = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsRefund($value) {
		$this->is_refund = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTransactionDate($value) {
		$this->transaction_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUpdateDate($value) {
		$this->update_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCreateDate($value) {
		$this->create_date = $value;
		return $this;
	}



}