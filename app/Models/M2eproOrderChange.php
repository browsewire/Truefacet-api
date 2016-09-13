<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproOrderChange
 */
class M2eproOrderChange extends Model
{
    protected $table = 'm2epro_order_change';

    public $timestamps = false;

    protected $fillable = [
        'component',
        'order_id',
        'action',
        'params',
        'creator_type',
        'processing_attempt_count',
        'processing_attempt_date',
        'hash',
        'update_date',
        'create_date'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getComponent() {
		return $this->component;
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
	public function getAction() {
		return $this->action;
	}

	/**
	 * @return mixed
	 */
	public function getParams() {
		return $this->params;
	}

	/**
	 * @return mixed
	 */
	public function getCreatorType() {
		return $this->creator_type;
	}

	/**
	 * @return mixed
	 */
	public function getProcessingAttemptCount() {
		return $this->processing_attempt_count;
	}

	/**
	 * @return mixed
	 */
	public function getProcessingAttemptDate() {
		return $this->processing_attempt_date;
	}

	/**
	 * @return mixed
	 */
	public function getHash() {
		return $this->hash;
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
	public function setComponent($value) {
		$this->component = $value;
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
	public function setAction($value) {
		$this->action = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setParams($value) {
		$this->params = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCreatorType($value) {
		$this->creator_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProcessingAttemptCount($value) {
		$this->processing_attempt_count = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProcessingAttemptDate($value) {
		$this->processing_attempt_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHash($value) {
		$this->hash = $value;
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