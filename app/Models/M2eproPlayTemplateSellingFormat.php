<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproPlayTemplateSellingFormat
 */
class M2eproPlayTemplateSellingFormat extends Model
{
    protected $table = 'm2epro_play_template_selling_format';

    protected $primaryKey = 'template_selling_format_id';

	public $timestamps = false;

    protected $fillable = [
        'qty_mode',
        'qty_custom_value',
        'qty_custom_attribute',
        'qty_percentage',
        'qty_max_posted_value_mode',
        'qty_max_posted_value',
        'price_gbr_mode',
        'price_gbr_custom_attribute',
        'price_gbr_coefficient',
        'price_euro_mode',
        'price_euro_custom_attribute',
        'price_euro_coefficient',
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
	public function getPriceGbrMode() {
		return $this->price_gbr_mode;
	}

	/**
	 * @return mixed
	 */
	public function getPriceGbrCustomAttribute() {
		return $this->price_gbr_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getPriceGbrCoefficient() {
		return $this->price_gbr_coefficient;
	}

	/**
	 * @return mixed
	 */
	public function getPriceEuroMode() {
		return $this->price_euro_mode;
	}

	/**
	 * @return mixed
	 */
	public function getPriceEuroCustomAttribute() {
		return $this->price_euro_custom_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getPriceEuroCoefficient() {
		return $this->price_euro_coefficient;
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
	public function setPriceGbrMode($value) {
		$this->price_gbr_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPriceGbrCustomAttribute($value) {
		$this->price_gbr_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPriceGbrCoefficient($value) {
		$this->price_gbr_coefficient = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPriceEuroMode($value) {
		$this->price_euro_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPriceEuroCustomAttribute($value) {
		$this->price_euro_custom_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPriceEuroCoefficient($value) {
		$this->price_euro_coefficient = $value;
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