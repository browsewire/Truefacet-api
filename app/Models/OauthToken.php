<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class OauthToken
 */
class OauthToken extends Model
{
    protected $table = 'oauth_token';

    protected $primaryKey = 'entity_id';

	public $timestamps = true;

    protected $fillable = [
        'consumer_id',
        'admin_id',
        'customer_id',
        'type',
        'token',
        'secret',
        'verifier',
        'callback_url',
        'revoked',
        'authorized'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getConsumerId() {
		return $this->consumer_id;
	}

	/**
	 * @return mixed
	 */
	public function getAdminId() {
		return $this->admin_id;
	}

	/**
	 * @return mixed
	 */
	public function getCustomerId() {
		return $this->customer_id;
	}

	/**
	 * @return mixed
	 */
	public function getType() {
		return $this->type;
	}

	/**
	 * @return mixed
	 */
	public function getToken() {
		return $this->token;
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
	public function getVerifier() {
		return $this->verifier;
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
	public function getRevoked() {
		return $this->revoked;
	}

	/**
	 * @return mixed
	 */
	public function getAuthorized() {
		return $this->authorized;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setConsumerId($value) {
		$this->consumer_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAdminId($value) {
		$this->admin_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomerId($value) {
		$this->customer_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setType($value) {
		$this->type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setToken($value) {
		$this->token = $value;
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
	public function setVerifier($value) {
		$this->verifier = $value;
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
	public function setRevoked($value) {
		$this->revoked = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAuthorized($value) {
		$this->authorized = $value;
		return $this;
	}



}