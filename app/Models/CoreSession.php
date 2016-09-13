<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CoreSession
 */
class CoreSession extends Model
{
    protected $table = 'core_session';

    protected $primaryKey = 'session_id';

	public $timestamps = false;

    protected $fillable = [
        'session_expires',
        'session_data'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getSessionExpires() {
		return $this->session_expires;
	}

	/**
	 * @return mixed
	 */
	public function getSessionData() {
		return $this->session_data;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setSessionExpires($value) {
		$this->session_expires = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSessionData($value) {
		$this->session_data = $value;
		return $this;
	}



}