<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class LogVisitor
 */
class LogVisitor extends Model
{
    protected $table = 'log_visitor';

    protected $primaryKey = 'visitor_id';

	public $timestamps = true;

    protected $fillable = [
        'session_id',
        'first_visit_at',
        'last_visit_at',
        'last_url_id',
        'store_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getSessionId() {
		return $this->session_id;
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
	public function getLastUrlId() {
		return $this->last_url_id;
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
	public function setSessionId($value) {
		$this->session_id = $value;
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
	public function setLastUrlId($value) {
		$this->last_url_id = $value;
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