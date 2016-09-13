<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class OauthConsumer
 */
class OauthConsumer extends Model
{
    protected $table = 'oauth_consumer';

    protected $primaryKey = 'entity_id';

	public $timestamps = true;

    protected $fillable = [
        'name',
        'key',
        'secret',
        'callback_url',
        'rejected_callback_url'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getName() {
		return $this->name;
	}

	/**
	 * @return mixed
	 */
	public function getKey() {
		return $this->key;
	}

	/**
	 * @return mixed
	 */
	public function getSecret() {
		return $this->secret;
	}

	/**
	 * @return mixed
	 */
	public function getCallbackUrl() {
		return $this->callback_url;
	}

	/**
	 * @return mixed
	 */
	public function getRejectedCallbackUrl() {
		return $this->rejected_callback_url;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setName($value) {
		$this->name = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setKey($value) {
		$this->key = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSecret($value) {
		$this->secret = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCallbackUrl($value) {
		$this->callback_url = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRejectedCallbackUrl($value) {
		$this->rejected_callback_url = $value;
		return $this;
	}



}