<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproBuyTemplateNewProductAttribute
 */
class M2eproBuyTemplateNewProductAttribute extends Model
{
    protected $table = 'm2epro_buy_template_new_product_attribute';

    public $timestamps = false;

    protected $fillable = [
        'template_new_product_id',
        'attribute_name',
        'mode',
        'recommended_value',
        'custom_value',
        'custom_attribute',
        'update_date',
        'create_date'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getTemplateNewProductId() {
		return $this->template_new_product_id;
	}

	/**
	 * @return mixed
	 */
	public function getAttributeName() {
		return $this->attribute_name;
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
	public function getRecommendedValue() {
		return $this->recommended_value;
	}

	/**
	 * @return mixed
	 */
	public function getCustomValue() {
		return $this->custom_value;
	}

	/**
	 * @return mixed
	 */
	public function getCustomAttribute() {
		return $this->custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getUpdateDate() {
		return $this->update_date;
	}

	/**
	 * @return mixed
	 */
	public function getCreateDate() {
		return $this->create_date;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateNewProductId($value) {
		$this->template_new_product_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAttributeName($value) {
		$this->attribute_name = $value;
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
	public function setRecommendedValue($value) {
		$this->recommended_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomValue($value) {
		$this->custom_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomAttribute($value) {
		$this->custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUpdateDate($value) {
		$this->update_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCreateDate($value) {
		$this->create_date = $value;
		return $this;
	}



}