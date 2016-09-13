<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class LogVisitorInfo
 */
class LogVisitorInfo extends Model
{
    protected $table = 'log_visitor_info';

    protected $primaryKey = 'visitor_id';

	public $timestamps = false;

    protected $fillable = [
        'http_referer',
        'https_user_agent',
        'https_accept_charset',
        'https_accept_language',
        'server_addr',
        'remote_addr'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getHttpReferer() {
		return $this->http_referer;
	}

	/**
	 * @return mixed
	 */
	public function getHttpsUserAgent() {
		return $this->https_user_agent;
	}

	/**
	 * @return mixed
	 */
	public function getHttpsAcceptCharset() {
		return $this->https_accept_charset;
	}

	/**
	 * @return mixed
	 */
	public function getHttpsAcceptLanguage() {
		return $this->https_accept_language;
	}

	/**
	 * @return mixed
	 */
	public function getServerAddr() {
		return $this->server_addr;
	}

	/**
	 * @return mixed
	 */
	public function getRemoteAddr() {
		return $this->remote_addr;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setHttpReferer($value) {
		$this->http_referer = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHttpsUserAgent($value) {
		$this->https_user_agent = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHttpsAcceptCharset($value) {
		$this->https_accept_charset = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setHttpsAcceptLanguage($value) {
		$this->https_accept_language = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setServerAddr($value) {
		$this->server_addr = $value;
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



}