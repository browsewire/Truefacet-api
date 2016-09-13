<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CustomerEavAttribute
 */
class CustomerEavAttribute extends Model
{
    protected $table = 'customer_eav_attribute';

    protected $primaryKey = 'attribute_id';

	public $timestamps = false;

    protected $fillable = [
        'is_visible',
        'input_filter',
        'multiline_count',
        'validate_rules',
        'is_system',
        'sort_order',
        'data_model'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getIsVisible() {
		return $this->is_visible;
	}

	/**
	 * @return mixed
	 */
	public function getInputFilter() {
		return $this->input_filter;
	}

	/**
	 * @return mixed
	 */
	public function getMultilineCount() {
		return $this->multiline_count;
	}

	/**
	 * @return mixed
	 */
	public function getValidateRules() {
		return $this->validate_rules;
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
	public function getSortOrder() {
		return $this->sort_order;
	}

	/**
	 * @return mixed
	 */
	public function getDataModel() {
		return $this->data_model;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsVisible($value) {
		$this->is_visible = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setInputFilter($value) {
		$this->input_filter = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMultilineCount($value) {
		$this->multiline_count = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setValidateRules($value) {
		$this->validate_rules = $value;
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
	public function setSortOrder($value) {
		$this->sort_order = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDataModel($value) {
		$this->data_model = $value;
		return $this;
	}



}