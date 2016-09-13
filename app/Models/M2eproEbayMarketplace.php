<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class M2eproEbayMarketplace
 */
class M2eproEbayMarketplace extends Model
{
    protected $table = 'm2epro_ebay_marketplace';

    protected $primaryKey = 'marketplace_id';

	public $timestamps = false;

    protected $fillable = [
        'currency',
        'is_multi_currency',
        'is_multivariation',
        'is_freight_shipping',
        'is_calculated_shipping',
        'is_tax_table',
        'is_vat',
        'is_stp',
        'is_stp_advanced',
        'is_map',
        'is_local_shipping_rate_table',
        'is_international_shipping_rate_table',
        'is_english_measurement_system',
        'is_metric_measurement_system',
        'is_cash_on_delivery',
        'is_global_shipping_program',
        'is_charity'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getCurrency() {
		return $this->currency;
	}

	/**
	 * @return mixed
	 */
	public function getIsMultiCurrency() {
		return $this->is_multi_currency;
	}

	/**
	 * @return mixed
	 */
	public function getIsMultivariation() {
		return $this->is_multivariation;
	}

	/**
	 * @return mixed
	 */
	public function getIsFreightShipping() {
		return $this->is_freight_shipping;
	}

	/**
	 * @return mixed
	 */
	public function getIsCalculatedShipping() {
		return $this->is_calculated_shipping;
	}

	/**
	 * @return mixed
	 */
	public function getIsTaxTable() {
		return $this->is_tax_table;
	}

	/**
	 * @return mixed
	 */
	public function getIsVat() {
		return $this->is_vat;
	}

	/**
	 * @return mixed
	 */
	public function getIsStp() {
		return $this->is_stp;
	}

	/**
	 * @return mixed
	 */
	public function getIsStpAdvanced() {
		return $this->is_stp_advanced;
	}

	/**
	 * @return mixed
	 */
	public function getIsMap() {
		return $this->is_map;
	}

	/**
	 * @return mixed
	 */
	public function getIsLocalShippingRateTable() {
		return $this->is_local_shipping_rate_table;
	}

	/**
	 * @return mixed
	 */
	public function getIsInternationalShippingRateTable() {
		return $this->is_international_shipping_rate_table;
	}

	/**
	 * @return mixed
	 */
	public function getIsEnglishMeasurementSystem() {
		return $this->is_english_measurement_system;
	}

	/**
	 * @return mixed
	 */
	public function getIsMetricMeasurementSystem() {
		return $this->is_metric_measurement_system;
	}

	/**
	 * @return mixed
	 */
	public function getIsCashOnDelivery() {
		return $this->is_cash_on_delivery;
	}

	/**
	 * @return mixed
	 */
	public function getIsGlobalShippingProgram() {
		return $this->is_global_shipping_program;
	}

	/**
	 * @return mixed
	 */
	public function getIsCharity() {
		return $this->is_charity;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setCurrency($value) {
		$this->currency = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsMultiCurrency($value) {
		$this->is_multi_currency = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsMultivariation($value) {
		$this->is_multivariation = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsFreightShipping($value) {
		$this->is_freight_shipping = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsCalculatedShipping($value) {
		$this->is_calculated_shipping = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsTaxTable($value) {
		$this->is_tax_table = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsVat($value) {
		$this->is_vat = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsStp($value) {
		$this->is_stp = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsStpAdvanced($value) {
		$this->is_stp_advanced = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsMap($value) {
		$this->is_map = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsLocalShippingRateTable($value) {
		$this->is_local_shipping_rate_table = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsInternationalShippingRateTable($value) {
		$this->is_international_shipping_rate_table = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsEnglishMeasurementSystem($value) {
		$this->is_english_measurement_system = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsMetricMeasurementSystem($value) {
		$this->is_metric_measurement_system = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsCashOnDelivery($value) {
		$this->is_cash_on_delivery = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsGlobalShippingProgram($value) {
		$this->is_global_shipping_program = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsCharity($value) {
		$this->is_charity = $value;
		return $this;
	}



}