<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproProcessingRequest
 */
class M2eproProcessingRequest extends Model
{
    protected $table = 'm2epro_processing_request';

    public $timestamps = false;

    protected $fillable = [
        'component',
        'perform_type',
        'next_part',
        'hash',
        'processing_hash',
        'request_body',
        'responser_model',
        'responser_params',
        'expiration_date',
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
	public function getPerformType() {
		return $this->perform_type;
	}

	/**
	 * @return mixed
	 */
	public function getNextPart() {
		return $this->next_part;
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
	public function getProcessingHash() {
		return $this->processing_hash;
	}

	/**
	 * @return mixed
	 */
	public function getRequestBody() {
		return $this->request_body;
	}

	/**
	 * @return mixed
	 */
	public function getResponserModel() {
		return $this->responser_model;
	}

	/**
	 * @return mixed
	 */
	public function getResponserParams() {
		return $this->responser_params;
	}

	/**
	 * @return mixed
	 */
	public function getExpirationDate() {
		return $this->expiration_date;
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
	public function setPerformType($value) {
		$this->perform_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNextPart($value) {
		$this->next_part = $value;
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
	public function setProcessingHash($value) {
		$this->processing_hash = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRequestBody($value) {
		$this->request_body = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setResponserModel($value) {
		$this->responser_model = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setResponserParams($value) {
		$this->responser_params = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setExpirationDate($value) {
		$this->expiration_date = $value;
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