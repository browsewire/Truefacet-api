<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproEbayTemplateCategorySpecific
 */
class M2eproEbayTemplateCategorySpecific extends Model
{
    protected $table = 'm2epro_ebay_template_category_specific';

    public $timestamps = false;

    protected $fillable = [
        'template_category_id',
        'mode',
        'mode_relation_id',
        'attribute_id',
        'attribute_title',
        'value_mode',
        'value_ebay_recommended',
        'value_custom_value',
        'value_custom_attribute'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getTemplateCategoryId() {
		return $this->template_category_id;
	}

	/**
	 * @return mixed
	 */
	public function getMode() {
		return $this->mode;
	}

	/**
	 * @return mixed
	 */
	public function getModeRelationId() {
		return $this->mode_relation_id;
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
	public function getAttributeTitle() {
		return $this->attribute_title;
	}

	/**
	 * @return mixed
	 */
	public function getValueMode() {
		return $this->value_mode;
	}

	/**
	 * @return mixed
	 */
	public function getValueEbayRecommended() {
		return $this->value_ebay_recommended;
	}

	/**
	 * @return mixed
	 */
	public function getValueCustomValue() {
		return $this->value_custom_value;
	}

	/**
	 * @return mixed
	 */
	public function getValueCustomAttribute() {
		return $this->value_custom_attribute;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateCategoryId($value) {
		$this->template_category_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setMode($value) {
		$this->mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setModeRelationId($value) {
		$this->mode_relation_id = $value;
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
	public function setAttributeTitle($value) {
		$this->attribute_title = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setValueMode($value) {
		$this->value_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setValueEbayRecommended($value) {
		$this->value_ebay_recommended = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setValueCustomValue($value) {
		$this->value_custom_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setValueCustomAttribute($value) {
		$this->value_custom_attribute = $value;
		return $this;
	}



}