<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CustomerpartnerEntity
 */
class CustomerpartnerEntity extends Model
{
    protected $table = 'customerpartner_entity';

    protected $primaryKey = 'entity_id';

	public $timestamps = true;

    protected $fillable = [
        'entity_type_id',
        'attribute_set_id',
        'website_id',
        'email',
        'group_id',
        'increment_id',
        'parent_id',
        'store_id',
        'is_active'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getEntityTypeId() {
		return $this->entity_type_id;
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
	public function getWebsiteId() {
		return $this->website_id;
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
	public function getGroupId() {
		return $this->group_id;
	}

	/**
	 * @return mixed
	 */
	public function getIncrementId() {
		return $this->increment_id;
	}

	/**
	 * @return mixed
	 */
	public function getParentId() {
		return $this->parent_id;
	}

	/**
	 * @return mixed
	 */
	public function getStoreId() {
		return $this->store_id;
	}

	/**
	 * @return mixed
	 */
	public function getIsActive() {
		return $this->is_active;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setEntityTypeId($value) {
		$this->entity_type_id = $value;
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
	public function setWebsiteId($value) {
		$this->website_id = $value;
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
	public function setGroupId($value) {
		$this->group_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIncrementId($value) {
		$this->increment_id = $value;
		return $this;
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
	public function setStoreId($value) {
		$this->store_id = $value;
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



}