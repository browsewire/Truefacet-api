<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class OauthNonce
 */
class OauthNonce extends Model
{
    protected $table = 'oauth_nonce';

    protected $primaryKey = 'nonce';

	public $timestamps = false;

    protected $fillable = [
        'timestamp'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getTimestamp() {
		return $this->timestamp;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setTimestamp($value) {
		$this->timestamp = $value;
		return $this;
	}



}