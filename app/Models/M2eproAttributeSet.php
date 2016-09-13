<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproAttributeSet
 */
class M2eproAttributeSet extends Model
{
    protected $table = 'm2epro_attribute_set';

    public $timestamps = false;

    protected $fillable = [
        'object_id',
        'object_type',
        'attribute_set_id',
        'update_date',
        'create_date'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getObjectId() {
		return $this->object_id;
	}

	/**
	 * @return mixed
	 */
	public function getObjectType() {
		return $this->object_type;
	}

	/**
	 * @return mixed
	 */
	public function getAttributeSetId() {
		return $this->attribute_set_id;
	}

	/**
	 * @return mixed
	 */
	public function getUpdateDate() {
		return $this->update_date;
	}

	/**
	 * @return mixed
	 */
	public function getCreateDate() {
		return $this->create_date;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setObjectId($value) {
		$this->object_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setObjectType($value) {
		$this->object_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAttributeSetId($value) {
		$this->attribute_set_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUpdateDate($value) {
		$this->update_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCreateDate($value) {
		$this->create_date = $value;
		return $this;
	}



}