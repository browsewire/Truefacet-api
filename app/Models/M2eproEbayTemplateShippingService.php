<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproEbayTemplateShippingService
 */
class M2eproEbayTemplateShippingService extends Model
{
    protected $table = 'm2epro_ebay_template_shipping_service';

    public $timestamps = false;

    protected $fillable = [
        'template_shipping_id',
        'shipping_type',
        'shipping_value',
        'cost_mode',
        'cost_value',
        'cost_additional_value',
        'cost_surcharge_value',
        'locations',
        'priority'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getTemplateShippingId() {
		return $this->template_shipping_id;
	}

	/**
	 * @return mixed
	 */
	public function getShippingType() {
		return $this->shipping_type;
	}

	/**
	 * @return mixed
	 */
	public function getShippingValue() {
		return $this->shipping_value;
	}

	/**
	 * @return mixed
	 */
	public function getCostMode() {
		return $this->cost_mode;
	}

	/**
	 * @return mixed
	 */
	public function getCostValue() {
		return $this->cost_value;
	}

	/**
	 * @return mixed
	 */
	public function getCostAdditionalValue() {
		return $this->cost_additional_value;
	}

	/**
	 * @return mixed
	 */
	public function getCostSurchargeValue() {
		return $this->cost_surcharge_value;
	}

	/**
	 * @return mixed
	 */
	public function getLocations() {
		return $this->locations;
	}

	/**
	 * @return mixed
	 */
	public function getPriority() {
		return $this->priority;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setTemplateShippingId($value) {
		$this->template_shipping_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingType($value) {
		$this->shipping_type = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setShippingValue($value) {
		$this->shipping_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCostMode($value) {
		$this->cost_mode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCostValue($value) {
		$this->cost_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCostAdditionalValue($value) {
		$this->cost_additional_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCostSurchargeValue($value) {
		$this->cost_surcharge_value = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setLocations($value) {
		$this->locations = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPriority($value) {
		$this->priority = $value;
		return $this;
	}



}