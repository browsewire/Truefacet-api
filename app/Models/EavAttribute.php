<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class EavAttribute
 */
class EavAttribute extends Model
{
    protected $table = 'eav_attribute';

    protected $primaryKey = 'attribute_id';

	public $timestamps = false;

    protected $fillable = [
        'entity_type_id',
        'attribute_code',
        'attribute_model',
        'backend_model',
        'backend_type',
        'backend_table',
        'frontend_model',
        'frontend_input',
        'frontend_label',
        'frontend_class',
        'source_model',
        'is_required',
        'is_user_defined',
        'default_value',
        'is_unique',
        'note'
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
	public function getAttributeCode() {
		return $this->attribute_code;
	}

	/**
	 * @return mixed
	 */
	public function getAttributeModel() {
		return $this->attribute_model;
	}

	/**
	 * @return mixed
	 */
	public function getBackendModel() {
		return $this->backend_model;
	}

	/**
	 * @return mixed
	 */
	public function getBackendType() {
		return $this->backend_type;
	}

	/**
	 * @return mixed
	 */
	public function getBackendTable() {
		return $this->backend_table;
	}

	/**
	 * @return mixed
	 */
	public function getFrontendModel() {
		return $this->frontend_model;
	}

	/**
	 * @return mixed
	 */
	public function getFrontendInput() {
		return $this->frontend_input;
	}

	/**
	 * @return mixed
	 */
	public function getFrontendLabel() {
		return $this->frontend_label;
	}

	/**
	 * @return mixed
	 */
	public function getFrontendClass() {
		return $this->frontend_class;
	}

	/**
	 * @return mixed
	 */
	public function getSourceModel() {
		return $this->source_model;
	}

	/**
	 * @return mixed
	 */
	public function getIsRequired() {
		return $this->is_required;
	}

	/**
	 * @return mixed
	 */
	public function getIsUserDefined() {
		return $this->is_user_defined;
	}

	/**
	 * @return mixed
	 */
	public function getDefaultValue() {
		return $this->default_value;
	}

	/**
	 * @return mixed
	 */
	public function getIsUnique() {
		return $this->is_unique;
	}

	/**
	 * @return mixed
	 */
	public function getNote() {
		return $this->note;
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
	public function setAttributeCode($value) {
		$this->attribute_code = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAttributeModel($value) {
		$this->attribute_model = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBackendModel($value) {
		$this->backend_model = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBackendType($value) {
		$this->backend_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setBackendTable($value) {
		$this->backend_table = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFrontendModel($value) {
		$this->frontend_model = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFrontendInput($value) {
		$this->frontend_input = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFrontendLabel($value) {
		$this->frontend_label = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setFrontendClass($value) {
		$this->frontend_class = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setSourceModel($value) {
		$this->source_model = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsRequired($value) {
		$this->is_required = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsUserDefined($value) {
		$this->is_user_defined = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDefaultValue($value) {
		$this->default_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsUnique($value) {
		$this->is_unique = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setNote($value) {
		$this->note = $value;
		return $this;
	}



}