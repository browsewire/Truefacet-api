<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class AdminRule
 */
class AdminRule extends Model
{
    protected $table = 'admin_rule';

    protected $primaryKey = 'rule_id';

	public $timestamps = false;

    protected $fillable = [
        'role_id',
        'resource_id',
        'privileges',
        'assert_id',
        'role_type',
        'permission'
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
	public function getPrivileges() {
		return $this->privileges;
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
	public function getPermission() {
		return $this->permission;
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
	public function setPrivileges($value) {
		$this->privileges = $value;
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
	public function setPermission($value) {
		$this->permission = $value;
		return $this;
	}



}