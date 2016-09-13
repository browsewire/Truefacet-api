<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class BrontoCommonApi
 */
class BrontoCommonApi extends Model
{
    protected $table = 'bronto_common_api';

    protected $primaryKey = 'token';

	public $timestamps = true;

    protected $fillable = [
        'session_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getSessionId() {
		return $this->session_id;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setSessionId($value) {
		$this->session_id = $value;
		return $this;
	}



}