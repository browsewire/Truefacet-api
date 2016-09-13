<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class EavAttributeGroup
 */
class EavAttributeGroup extends Model
{
    protected $table = 'eav_attribute_group';

    protected $primaryKey = 'attribute_group_id';

	public $timestamps = false;

    protected $fillable = [
        'attribute_set_id',
        'attribute_group_name',
        'sort_order',
        'default_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getAttributeSetId() {
		return $this->attribute_set_id;
	}

	/**
	 * @return mixed
	 */
	public function getAttributeGroupName() {
		return $this->attribute_group_name;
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
	public function getDefaultId() {
		return $this->default_id;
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
	public function setAttributeGroupName($value) {
		$this->attribute_group_name = $value;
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
	public function setDefaultId($value) {
		$this->default_id = $value;
		return $this;
	}



}