<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Api2AclAttribute
 */
class Api2AclAttribute extends Model
{
    protected $table = 'api2_acl_attribute';

    protected $primaryKey = 'entity_id';

	public $timestamps = false;

    protected $fillable = [
        'user_type',
        'resource_id',
        'operation',
        'allowed_attributes'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getUserType() {
		return $this->user_type;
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
	public function getOperation() {
		return $this->operation;
	}

	/**
	 * @return mixed
	 */
	public function getAllowedAttributes() {
		return $this->allowed_attributes;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setUserType($value) {
		$this->user_type = $value;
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
	public function setOperation($value) {
		$this->operation = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAllowedAttributes($value) {
		$this->allowed_attributes = $value;
		return $this;
	}



}