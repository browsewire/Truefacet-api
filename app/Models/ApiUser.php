<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ApiUser
 */
class ApiUser extends Model
{
    protected $table = 'api_user';

    protected $primaryKey = 'user_id';

	public $timestamps = false;

    protected $fillable = [
        'firstname',
        'lastname',
        'email',
        'username',
        'api_key',
        'created',
        'modified',
        'lognum',
        'reload_acl_flag',
        'is_active'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getFirstname() {
		return $this->firstname;
	}

	/**
	 * @return mixed
	 */
	public function getLastname() {
		return $this->lastname;
	}

	/**
	 * @return mixed
	 */
	public function getEmail() {
		return $this->email;
	}

	/**
	 * @return mixed
	 */
	public function getUsername() {
		return $this->username;
	}

	/**
	 * @return mixed
	 */
	public function getApiKey() {
		return $this->api_key;
	}

	/**
	 * @return mixed
	 */
	public function getCreated() {
		return $this->created;
	}

	/**
	 * @return mixed
	 */
	public function getModified() {
		return $this->modified;
	}

	/**
	 * @return mixed
	 */
	public function getLognum() {
		return $this->lognum;
	}

	/**
	 * @return mixed
	 */
	public function getReloadAclFlag() {
		return $this->reload_acl_flag;
	}

	/**
	 * @return mixed
	 */
	public function getIsActive() {
		return $this->is_active;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setFirstname($value) {
		$this->firstname = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLastname($value) {
		$this->lastname = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEmail($value) {
		$this->email = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUsername($value) {
		$this->username = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setApiKey($value) {
		$this->api_key = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCreated($value) {
		$this->created = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setModified($value) {
		$this->modified = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLognum($value) {
		$this->lognum = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setReloadAclFlag($value) {
		$this->reload_acl_flag = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsActive($value) {
		$this->is_active = $value;
		return $this;
	}



}