<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class LogVisitorOnline
 */
class LogVisitorOnline extends Model
{
    protected $table = 'log_visitor_online';

    protected $primaryKey = 'visitor_id';

	public $timestamps = true;

    protected $fillable = [
        'visitor_type',
        'remote_addr',
        'first_visit_at',
        'last_visit_at',
        'customer_id',
        'last_url'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getVisitorType() {
		return $this->visitor_type;
	}

	/**
	 * @return mixed
	 */
	public function getRemoteAddr() {
		return $this->remote_addr;
	}

	/**
	 * @return mixed
	 */
	public function getFirstVisitAt() {
		return $this->first_visit_at;
	}

	/**
	 * @return mixed
	 */
	public function getLastVisitAt() {
		return $this->last_visit_at;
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
	public function getLastUrl() {
		return $this->last_url;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setVisitorType($value) {
		$this->visitor_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRemoteAddr($value) {
		$this->remote_addr = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFirstVisitAt($value) {
		$this->first_visit_at = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLastVisitAt($value) {
		$this->last_visit_at = $value;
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
	public function setLastUrl($value) {
		$this->last_url = $value;
		return $this;
	}



}