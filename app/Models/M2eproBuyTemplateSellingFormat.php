<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproBuyTemplateSellingFormat
 */
class M2eproBuyTemplateSellingFormat extends Model
{
    protected $table = 'm2epro_buy_template_selling_format';

    protected $primaryKey = 'template_selling_format_id';

	public $timestamps = false;

    protected $fillable = [
        'qty_mode',
        'qty_custom_value',
        'qty_custom_attribute',
        'qty_percentage',
        'qty_max_posted_value_mode',
        'qty_max_posted_value',
        'price_mode',
        'price_custom_attribute',
        'price_coefficient',
        'price_variation_mode'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getQtyMode() {
		return $this->qty_mode;
	}

	/**
	 * @return mixed
	 */
	public function getQtyCustomValue() {
		return $this->qty_custom_value;
	}

	/**
	 * @return mixed
	 */
	public function getQtyCustomAttribute() {
		return $this->qty_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getQtyPercentage() {
		return $this->qty_percentage;
	}

	/**
	 * @return mixed
	 */
	public function getQtyMaxPostedValueMode() {
		return $this->qty_max_posted_value_mode;
	}

	/**
	 * @return mixed
	 */
	public function getQtyMaxPostedValue() {
		return $this->qty_max_posted_value;
	}

	/**
	 * @return mixed
	 */
	public function getPriceMode() {
		return $this->price_mode;
	}

	/**
	 * @return mixed
	 */
	public function getPriceCustomAttribute() {
		return $this->price_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getPriceCoefficient() {
		return $this->price_coefficient;
	}

	/**
	 * @return mixed
	 */
	public function getPriceVariationMode() {
		return $this->price_variation_mode;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setQtyMode($value) {
		$this->qty_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQtyCustomValue($value) {
		$this->qty_custom_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQtyCustomAttribute($value) {
		$this->qty_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQtyPercentage($value) {
		$this->qty_percentage = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQtyMaxPostedValueMode($value) {
		$this->qty_max_posted_value_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setQtyMaxPostedValue($value) {
		$this->qty_max_posted_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPriceMode($value) {
		$this->price_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPriceCustomAttribute($value) {
		$this->price_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPriceCoefficient($value) {
		$this->price_coefficient = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPriceVariationMode($value) {
		$this->price_variation_mode = $value;
		return $this;
	}



}