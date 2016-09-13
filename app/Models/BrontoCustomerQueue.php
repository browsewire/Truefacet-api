<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class BrontoCustomerQueue
 */
class BrontoCustomerQueue extends Model
{
    protected $table = 'bronto_customer_queue';

    public $timestamps = true;

    protected $fillable = [
        'queue_id',
        'customer_id',
        'store_id',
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
	public function getCustomerId() {
		return $this->customer_id;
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
	public function setCustomerId($value) {
		$this->customer_id = $value;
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