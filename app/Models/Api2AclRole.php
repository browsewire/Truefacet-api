<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Api2AclRole
 */
class Api2AclRole extends Model
{
    protected $table = 'api2_acl_role';

    protected $primaryKey = 'entity_id';

	public $timestamps = true;

    protected $fillable = [
        'role_name'
    ];

    protected $guarded = [];

    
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
	public function setRoleName($value) {
		$this->role_name = $value;
		return $this;
	}



}