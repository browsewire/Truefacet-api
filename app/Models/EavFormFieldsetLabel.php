<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class EavFormFieldsetLabel
 */
class EavFormFieldsetLabel extends Model
{
    protected $table = 'eav_form_fieldset_label';

    public $timestamps = false;

    protected $fillable = [
        'fieldset_id',
        'store_id',
        'label'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getFieldsetId() {
		return $this->fieldset_id;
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
	public function getLabel() {
		return $this->label;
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
	public function setStoreId($value) {
		$this->store_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLabel($value) {
		$this->label = $value;
		return $this;
	}



}