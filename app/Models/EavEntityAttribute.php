<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class EavEntityAttribute
 */
class EavEntityAttribute extends Model
{
    protected $table = 'eav_entity_attribute';

    protected $primaryKey = 'entity_attribute_id';

	public $timestamps = false;

    protected $fillable = [
        'entity_type_id',
        'attribute_set_id',
        'attribute_group_id',
        'attribute_id',
        'sort_order'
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
	public function getAttributeGroupId() {
		return $this->attribute_group_id;
	}

	/**
	 * @return mixed
	 */
	public function getAttributeId() {
		return $this->attribute_id;
	}

	/**
	 * @return mixed
	 */
	public function getSortOrder() {
		return $this->sort_order;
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
	public function setAttributeGroupId($value) {
		$this->attribute_group_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAttributeId($value) {
		$this->attribute_id = $value;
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



}