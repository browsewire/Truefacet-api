<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CustomerFormAttribute
 */
class CustomerFormAttribute extends Model
{
    protected $table = 'customer_form_attribute';

    public $timestamps = false;

    protected $fillable = [
        'form_code',
        'attribute_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getFormCode() {
		return $this->form_code;
	}

	/**
	 * @return mixed
	 */
	public function getAttributeId() {
		return $this->attribute_id;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setFormCode($value) {
		$this->form_code = $value;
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



}