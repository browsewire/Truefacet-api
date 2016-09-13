<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Api2AclUser
 */
class Api2AclUser extends Model
{
    protected $table = 'api2_acl_user';

    protected $primaryKey = 'admin_id';

	public $timestamps = false;

    protected $fillable = [
        'role_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getRoleId() {
		return $this->role_id;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setRoleId($value) {
		$this->role_id = $value;
		return $this;
	}



}