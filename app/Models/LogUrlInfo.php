<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class LogUrlInfo
 */
class LogUrlInfo extends Model
{
    protected $table = 'log_url_info';

    protected $primaryKey = 'url_id';

	public $timestamps = false;

    protected $fillable = [
        'url',
        'referer'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getUrl() {
		return $this->url;
	}

	/**
	 * @return mixed
	 */
	public function getReferer() {
		return $this->referer;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setUrl($value) {
		$this->url = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setReferer($value) {
		$this->referer = $value;
		return $this;
	}



}