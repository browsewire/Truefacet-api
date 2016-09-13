<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class EavFormFieldset
 */
class EavFormFieldset extends Model
{
    protected $table = 'eav_form_fieldset';

    protected $primaryKey = 'fieldset_id';

	public $timestamps = false;

    protected $fillable = [
        'type_id',
        'code',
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
	public function getCode() {
		return $this->code;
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
	public function setCode($value) {
		$this->code = $value;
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