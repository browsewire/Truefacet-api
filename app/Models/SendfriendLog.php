<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SendfriendLog
 */
class SendfriendLog extends Model
{
    protected $table = 'sendfriend_log';

    protected $primaryKey = 'log_id';

	public $timestamps = false;

    protected $fillable = [
        'ip',
        'time',
        'website_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getIp() {
		return $this->ip;
	}

	/**
	 * @return mixed
	 */
	public function getTime() {
		return $this->time;
	}

	/**
	 * @return mixed
	 */
	public function getWebsiteId() {
		return $this->website_id;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setIp($value) {
		$this->ip = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTime($value) {
		$this->time = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWebsiteId($value) {
		$this->website_id = $value;
		return $this;
	}



}