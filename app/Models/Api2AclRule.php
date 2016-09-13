<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Api2AclRule
 */
class Api2AclRule extends Model
{
    protected $table = 'api2_acl_rule';

    protected $primaryKey = 'entity_id';

	public $timestamps = false;

    protected $fillable = [
        'role_id',
        'resource_id',
        'privilege'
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
	public function getPrivilege() {
		return $this->privilege;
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
	public function setPrivilege($value) {
		$this->privilege = $value;
		return $this;
	}



}