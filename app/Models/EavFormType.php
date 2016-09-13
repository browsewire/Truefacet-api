<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class EavFormType
 */
class EavFormType extends Model
{
    protected $table = 'eav_form_type';

    protected $primaryKey = 'type_id';

	public $timestamps = false;

    protected $fillable = [
        'code',
        'label',
        'is_system',
        'theme',
        'store_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getCode() {
		return $this->code;
	}

	/**
	 * @return mixed
	 */
	public function getLabel() {
		return $this->label;
	}

	/**
	 * @return mixed
	 */
	public function getIsSystem() {
		return $this->is_system;
	}

	/**
	 * @return mixed
	 */
	public function getTheme() {
		return $this->theme;
	}

	/**
	 * @return mixed
	 */
	public function getStoreId() {
		return $this->store_id;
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
	public function setLabel($value) {
		$this->label = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsSystem($value) {
		$this->is_system = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTheme($value) {
		$this->theme = $value;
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



}