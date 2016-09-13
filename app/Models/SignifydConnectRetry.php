<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SignifydConnectRetries
 */
class SignifydConnectRetries extends Model
{
    protected $table = 'signifyd_connect_retries';

    protected $primaryKey = 'order_increment';

	public $timestamps = false;

    protected $fillable = [
        'created'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getCreated() {
		return $this->created;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setCreated($value) {
		$this->created = $value;
		return $this;
	}



}