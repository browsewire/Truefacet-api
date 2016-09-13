<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ApiSession
 */
class ApiSession extends Model
{
    protected $table = 'api_session';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'logdate',
        'sessid'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getUserId() {
		return $this->user_id;
	}

	/**
	 * @return mixed
	 */
	public function getLogdate() {
		return $this->logdate;
	}

	/**
	 * @return mixed
	 */
	public function getSessid() {
		return $this->sessid;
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
	public function setLogdate($value) {
		$this->logdate = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSessid($value) {
		$this->sessid = $value;
		return $this;
	}



}