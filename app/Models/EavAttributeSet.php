<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class EavAttributeSet
 */
class EavAttributeSet extends Model
{
    protected $table = 'eav_attribute_set';

    protected $primaryKey = 'attribute_set_id';

	public $timestamps = false;

    protected $fillable = [
        'entity_type_id',
        'attribute_set_name',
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
	public function getAttributeSetName() {
		return $this->attribute_set_name;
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
	public function setAttributeSetName($value) {
		$this->attribute_set_name = $value;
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