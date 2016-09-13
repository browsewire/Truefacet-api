<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class EbayuserToken
 */
class EbayuserToken extends Model
{
    protected $table = 'ebayuser_token';

    public $timestamps = false;

    protected $fillable = [
        'user_emailid',
        'user_id',
        'user_token',
        'token_registration',
        'status',
        'running_status',
        'running_starttime',
        'running_endtime',
        'importtype',
        'error_count',
        'tf_user_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getUserEmailid() {
		return $this->user_emailid;
	}

	/**
	 * @return mixed
	 */
	public function getUserId() {
		return $this->user_id;
	}

	/**
	 * @return mixed
	 */
	public function getUserToken() {
		return $this->user_token;
	}

	/**
	 * @return mixed
	 */
	public function getTokenRegistration() {
		return $this->token_registration;
	}

	/**
	 * @return mixed
	 */
	public function getStatus() {
		return $this->status;
	}

	/**
	 * @return mixed
	 */
	public function getRunningStatus() {
		return $this->running_status;
	}

	/**
	 * @return mixed
	 */
	public function getRunningStarttime() {
		return $this->running_starttime;
	}

	/**
	 * @return mixed
	 */
	public function getRunningEndtime() {
		return $this->running_endtime;
	}

	/**
	 * @return mixed
	 */
	public function getImporttype() {
		return $this->importtype;
	}

	/**
	 * @return mixed
	 */
	public function getErrorCount() {
		return $this->error_count;
	}

	/**
	 * @return mixed
	 */
	public function getTfUserId() {
		return $this->tf_user_id;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setUserEmailid($value) {
		$this->user_emailid = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUserId($value) {
		$this->user_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUserToken($value) {
		$this->user_token = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTokenRegistration($value) {
		$this->token_registration = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStatus($value) {
		$this->status = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRunningStatus($value) {
		$this->running_status = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRunningStarttime($value) {
		$this->running_starttime = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRunningEndtime($value) {
		$this->running_endtime = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setImporttype($value) {
		$this->importtype = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setErrorCount($value) {
		$this->error_count = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTfUserId($value) {
		$this->tf_user_id = $value;
		return $this;
	}



}