<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproLockedObject
 */
class M2eproLockedObject extends Model
{
    protected $table = 'm2epro_locked_object';

    public $timestamps = false;

    protected $fillable = [
        'model_name',
        'object_id',
        'related_hash',
        'tag',
        'description',
        'update_date',
        'create_date'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getModelName() {
		return $this->model_name;
	}

	/**
	 * @return mixed
	 */
	public function getObjectId() {
		return $this->object_id;
	}

	/**
	 * @return mixed
	 */
	public function getRelatedHash() {
		return $this->related_hash;
	}

	/**
	 * @return mixed
	 */
	public function getTag() {
		return $this->tag;
	}

	/**
	 * @return mixed
	 */
	public function getDescription() {
		return $this->description;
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
	public function setModelName($value) {
		$this->model_name = $value;
		return $this;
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
	public function setRelatedHash($value) {
		$this->related_hash = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTag($value) {
		$this->tag = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDescription($value) {
		$this->description = $value;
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