<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class BrontoOrderQueue
 */
class BrontoOrderQueue extends Model
{
    protected $table = 'bronto_order_queue';

    public $timestamps = true;

    protected $fillable = [
        'queue_id',
        'order_id',
        'quote_id',
        'store_id',
        'bronto_tid',
        'bronto_imported',
        'bronto_suppressed'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getQueueId() {
		return $this->queue_id;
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
	public function getQuoteId() {
		return $this->quote_id;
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
	public function getBrontoTid() {
		return $this->bronto_tid;
	}

	/**
	 * @return mixed
	 */
	public function getBrontoImported() {
		return $this->bronto_imported;
	}

	/**
	 * @return mixed
	 */
	public function getBrontoSuppressed() {
		return $this->bronto_suppressed;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setQueueId($value) {
		$this->queue_id = $value;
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
	public function setQuoteId($value) {
		$this->quote_id = $value;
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
	public function setBrontoTid($value) {
		$this->bronto_tid = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBrontoImported($value) {
		$this->bronto_imported = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBrontoSuppressed($value) {
		$this->bronto_suppressed = $value;
		return $this;
	}



}