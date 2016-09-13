<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class AdminRole
 */
class AdminRole extends Model
{
    protected $table = 'admin_role';

    protected $primaryKey = 'role_id';

	public $timestamps = false;

    protected $fillable = [
        'parent_id',
        'tree_level',
        'sort_order',
        'role_type',
        'user_id',
        'role_name'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getParentId() {
		return $this->parent_id;
	}

	/**
	 * @return mixed
	 */
	public function getTreeLevel() {
		return $this->tree_level;
	}

	/**
	 * @return mixed
	 */
	public function getSortOrder() {
		return $this->sort_order;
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
	public function getUserId() {
		return $this->user_id;
	}

	/**
	 * @return mixed
	 */
	public function getRoleName() {
		return $this->role_name;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setParentId($value) {
		$this->parent_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTreeLevel($value) {
		$this->tree_level = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSortOrder($value) {
		$this->sort_order = $value;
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
	public function setUserId($value) {
		$this->user_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRoleName($value) {
		$this->role_name = $value;
		return $this;
	}



}