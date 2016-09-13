<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ApiRule
 */
class ApiRule extends Model
{
    protected $table = 'api_rule';

    protected $primaryKey = 'rule_id';

	public $timestamps = false;

    protected $fillable = [
        'role_id',
        'resource_id',
        'api_privileges',
        'assert_id',
        'role_type',
        'api_permission'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getRoleId() {
		return $this->role_id;
	}

	/**
	 * @return mixed
	 */
	public function getResourceId() {
		return $this->resource_id;
	}

	/**
	 * @return mixed
	 */
	public function getApiPrivileges() {
		return $this->api_privileges;
	}

	/**
	 * @return mixed
	 */
	public function getAssertId() {
		return $this->assert_id;
	}

	/**
	 * @return mixed
	 */
	public function getRoleType() {
		return $this->role_type;
	}

	/**
	 * @return mixed
	 */
	public function getApiPermission() {
		return $this->api_permission;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setRoleId($value) {
		$this->role_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setResourceId($value) {
		$this->resource_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setApiPrivileges($value) {
		$this->api_privileges = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAssertId($value) {
		$this->assert_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRoleType($value) {
		$this->role_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setApiPermission($value) {
		$this->api_permission = $value;
		return $this;
	}



}