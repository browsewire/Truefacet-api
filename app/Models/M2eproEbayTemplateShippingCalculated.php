<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproEbayTemplateShippingCalculated
 */
class M2eproEbayTemplateShippingCalculated extends Model
{
    protected $table = 'm2epro_ebay_template_shipping_calculated';

    protected $primaryKey = 'template_shipping_id';

	public $timestamps = false;

    protected $fillable = [
        'measurement_system',
        'package_size_mode',
        'package_size_value',
        'package_size_attribute',
        'dimension_mode',
        'dimension_width_value',
        'dimension_width_attribute',
        'dimension_length_value',
        'dimension_length_attribute',
        'dimension_depth_value',
        'dimension_depth_attribute',
        'weight_mode',
        'weight_minor',
        'weight_major',
        'weight_attribute',
        'local_handling_cost',
        'international_handling_cost'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getMeasurementSystem() {
		return $this->measurement_system;
	}

	/**
	 * @return mixed
	 */
	public function getPackageSizeMode() {
		return $this->package_size_mode;
	}

	/**
	 * @return mixed
	 */
	public function getPackageSizeValue() {
		return $this->package_size_value;
	}

	/**
	 * @return mixed
	 */
	public function getPackageSizeAttribute() {
		return $this->package_size_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getDimensionMode() {
		return $this->dimension_mode;
	}

	/**
	 * @return mixed
	 */
	public function getDimensionWidthValue() {
		return $this->dimension_width_value;
	}

	/**
	 * @return mixed
	 */
	public function getDimensionWidthAttribute() {
		return $this->dimension_width_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getDimensionLengthValue() {
		return $this->dimension_length_value;
	}

	/**
	 * @return mixed
	 */
	public function getDimensionLengthAttribute() {
		return $this->dimension_length_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getDimensionDepthValue() {
		return $this->dimension_depth_value;
	}

	/**
	 * @return mixed
	 */
	public function getDimensionDepthAttribute() {
		return $this->dimension_depth_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getWeightMode() {
		return $this->weight_mode;
	}

	/**
	 * @return mixed
	 */
	public function getWeightMinor() {
		return $this->weight_minor;
	}

	/**
	 * @return mixed
	 */
	public function getWeightMajor() {
		return $this->weight_major;
	}

	/**
	 * @return mixed
	 */
	public function getWeightAttribute() {
		return $this->weight_attribute;
	}

	/**
	 * @return mixed
	 */
	public function getLocalHandlingCost() {
		return $this->local_handling_cost;
	}

	/**
	 * @return mixed
	 */
	public function getInternationalHandlingCost() {
		return $this->international_handling_cost;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setMeasurementSystem($value) {
		$this->measurement_system = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPackageSizeMode($value) {
		$this->package_size_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPackageSizeValue($value) {
		$this->package_size_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPackageSizeAttribute($value) {
		$this->package_size_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDimensionMode($value) {
		$this->dimension_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDimensionWidthValue($value) {
		$this->dimension_width_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDimensionWidthAttribute($value) {
		$this->dimension_width_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDimensionLengthValue($value) {
		$this->dimension_length_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDimensionLengthAttribute($value) {
		$this->dimension_length_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDimensionDepthValue($value) {
		$this->dimension_depth_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setDimensionDepthAttribute($value) {
		$this->dimension_depth_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWeightMode($value) {
		$this->weight_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWeightMinor($value) {
		$this->weight_minor = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWeightMajor($value) {
		$this->weight_major = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setWeightAttribute($value) {
		$this->weight_attribute = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLocalHandlingCost($value) {
		$this->local_handling_cost = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setInternationalHandlingCost($value) {
		$this->international_handling_cost = $value;
		return $this;
	}



}