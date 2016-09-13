<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class EavAttributeLabel
 */
class EavAttributeLabel extends Model
{
    protected $table = 'eav_attribute_label';

    protected $primaryKey = 'attribute_label_id';

	public $timestamps = false;

    protected $fillable = [
        'attribute_id',
        'store_id',
        'value'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getAttributeId() {
		return $this->attribute_id;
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
	public function getValue() {
		return $this->value;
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
	public function setStoreId($value) {
		$this->store_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setValue($value) {
		$this->value = $value;
		return $this;
	}



}