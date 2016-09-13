<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class EavFormElement
 */
class EavFormElement extends Model
{
    protected $table = 'eav_form_element';

    protected $primaryKey = 'element_id';

	public $timestamps = false;

    protected $fillable = [
        'type_id',
        'fieldset_id',
        'attribute_id',
        'sort_order'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getTypeId() {
		return $this->type_id;
	}

	/**
	 * @return mixed
	 */
	public function getFieldsetId() {
		return $this->fieldset_id;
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
	public function setTypeId($value) {
		$this->type_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFieldsetId($value) {
		$this->fieldset_id = $value;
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