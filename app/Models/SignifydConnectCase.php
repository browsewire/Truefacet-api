<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SignifydConnectCase
 */
class SignifydConnectCase extends Model
{
    protected $table = 'signifyd_connect_case';

    protected $primaryKey = 'order_increment';

	public $timestamps = false;

    protected $fillable = [
        'signifyd_status',
        'code',
        'score',
        'guarantee',
        'entries',
        'transaction_id',
        'created',
        'updated'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getSignifydStatus() {
		return $this->signifyd_status;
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
	public function getScore() {
		return $this->score;
	}

	/**
	 * @return mixed
	 */
	public function getGuarantee() {
		return $this->guarantee;
	}

	/**
	 * @return mixed
	 */
	public function getEntries() {
		return $this->entries;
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
	public function getCreated() {
		return $this->created;
	}

	/**
	 * @return mixed
	 */
	public function getUpdated() {
		return $this->updated;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setSignifydStatus($value) {
		$this->signifyd_status = $value;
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
	public function setScore($value) {
		$this->score = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setGuarantee($value) {
		$this->guarantee = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEntries($value) {
		$this->entries = $value;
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
	public function setCreated($value) {
		$this->created = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUpdated($value) {
		$this->updated = $value;
		return $this;
	}



}