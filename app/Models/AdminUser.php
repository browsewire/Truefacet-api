<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class AdminUser
 */
class AdminUser extends Model
{
    protected $table = 'admin_user';

    protected $primaryKey = 'user_id';

	public $timestamps = true;

    protected $fillable = [
        'firstname',
        'lastname',
        'email',
        'username',
        'password',
        'created',
        'modified',
        'logdate',
        'lognum',
        'reload_acl_flag',
        'is_active',
        'extra',
        'rp_token',
        'rp_token_created_at'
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
	public function getPassword() {
		return $this->password;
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
	public function getLogdate() {
		return $this->logdate;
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
	 * @return mixed
	 */
	public function getExtra() {
		return $this->extra;
	}

	/**
	 * @return mixed
	 */
	public function getRpToken() {
		return $this->rp_token;
	}

	/**
	 * @return mixed
	 */
	public function getRpTokenCreatedAt() {
		return $this->rp_token_created_at;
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
	public function setPassword($value) {
		$this->password = $value;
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
	public function setLogdate($value) {
		$this->logdate = $value;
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

	/**
	 * @param $value
	 * @return $this
	 */
	public function setExtra($value) {
		$this->extra = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRpToken($value) {
		$this->rp_token = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRpTokenCreatedAt($value) {
		$this->rp_token_created_at = $value;
		return $this;
	}



}