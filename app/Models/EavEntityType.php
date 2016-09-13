<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class EavEntityType
 */
class EavEntityType extends Model
{
    protected $table = 'eav_entity_type';

    protected $primaryKey = 'entity_type_id';

	public $timestamps = false;

    protected $fillable = [
        'entity_type_code',
        'entity_model',
        'attribute_model',
        'entity_table',
        'value_table_prefix',
        'entity_id_field',
        'is_data_sharing',
        'data_sharing_key',
        'default_attribute_set_id',
        'increment_model',
        'increment_per_store',
        'increment_pad_length',
        'increment_pad_char',
        'additional_attribute_table',
        'entity_attribute_collection'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getEntityTypeCode() {
		return $this->entity_type_code;
	}

	/**
	 * @return mixed
	 */
	public function getEntityModel() {
		return $this->entity_model;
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
	public function getEntityTable() {
		return $this->entity_table;
	}

	/**
	 * @return mixed
	 */
	public function getValueTablePrefix() {
		return $this->value_table_prefix;
	}

	/**
	 * @return mixed
	 */
	public function getEntityIdField() {
		return $this->entity_id_field;
	}

	/**
	 * @return mixed
	 */
	public function getIsDataSharing() {
		return $this->is_data_sharing;
	}

	/**
	 * @return mixed
	 */
	public function getDataSharingKey() {
		return $this->data_sharing_key;
	}

	/**
	 * @return mixed
	 */
	public function getDefaultAttributeSetId() {
		return $this->default_attribute_set_id;
	}

	/**
	 * @return mixed
	 */
	public function getIncrementModel() {
		return $this->increment_model;
	}

	/**
	 * @return mixed
	 */
	public function getIncrementPerStore() {
		return $this->increment_per_store;
	}

	/**
	 * @return mixed
	 */
	public function getIncrementPadLength() {
		return $this->increment_pad_length;
	}

	/**
	 * @return mixed
	 */
	public function getIncrementPadChar() {
		return $this->increment_pad_char;
	}

	/**
	 * @return mixed
	 */
	public function getAdditionalAttributeTable() {
		return $this->additional_attribute_table;
	}

	/**
	 * @return mixed
	 */
	public function getEntityAttributeCollection() {
		return $this->entity_attribute_collection;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setEntityTypeCode($value) {
		$this->entity_type_code = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEntityModel($value) {
		$this->entity_model = $value;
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
	public function setEntityTable($value) {
		$this->entity_table = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setValueTablePrefix($value) {
		$this->value_table_prefix = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEntityIdField($value) {
		$this->entity_id_field = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsDataSharing($value) {
		$this->is_data_sharing = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDataSharingKey($value) {
		$this->data_sharing_key = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDefaultAttributeSetId($value) {
		$this->default_attribute_set_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIncrementModel($value) {
		$this->increment_model = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIncrementPerStore($value) {
		$this->increment_per_store = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIncrementPadLength($value) {
		$this->increment_pad_length = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIncrementPadChar($value) {
		$this->increment_pad_char = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAdditionalAttributeTable($value) {
		$this->additional_attribute_table = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setEntityAttributeCollection($value) {
		$this->entity_attribute_collection = $value;
		return $this;
	}



}