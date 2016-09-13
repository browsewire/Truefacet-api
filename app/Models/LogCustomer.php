<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class LogCustomer
 */
class LogCustomer extends Model
{
    protected $table = 'log_customer';

    protected $primaryKey = 'log_id';

	public $timestamps = true;

    protected $fillable = [
        'visitor_id',
        'customer_id',
        'login_at',
        'logout_at',
        'store_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getVisitorId() {
		return $this->visitor_id;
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
	public function getLoginAt() {
		return $this->login_at;
	}

	/**
	 * @return mixed
	 */
	public function getLogoutAt() {
		return $this->logout_at;
	}

	/**
	 * @return mixed
	 */
	public function getStoreId() {
		return $this->store_id;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setVisitorId($value) {
		$this->visitor_id = $value;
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
	public function setLoginAt($value) {
		$this->login_at = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLogoutAt($value) {
		$this->logout_at = $value;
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



}