<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class TaxCalculationRate
 */
class TaxCalculationRate extends Model
{
    protected $table = 'tax_calculation_rate';

    protected $primaryKey = 'tax_calculation_rate_id';

	public $timestamps = false;

    protected $fillable = [
        'tax_country_id',
        'tax_region_id',
        'tax_postcode',
        'code',
        'rate',
        'zip_is_range',
        'zip_from',
        'zip_to'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getTaxCountryId() {
		return $this->tax_country_id;
	}

	/**
	 * @return mixed
	 */
	public function getTaxRegionId() {
		return $this->tax_region_id;
	}

	/**
	 * @return mixed
	 */
	public function getTaxPostcode() {
		return $this->tax_postcode;
	}

	/**
	 * @return mixed
	 */
	public function getCode() {
		return $this->code;
	}

	/**
	 * @return mixed
	 */
	public function getRate() {
		return $this->rate;
	}

	/**
	 * @return mixed
	 */
	public function getZipIsRange() {
		return $this->zip_is_range;
	}

	/**
	 * @return mixed
	 */
	public function getZipFrom() {
		return $this->zip_from;
	}

	/**
	 * @return mixed
	 */
	public function getZipTo() {
		return $this->zip_to;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setTaxCountryId($value) {
		$this->tax_country_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTaxRegionId($value) {
		$this->tax_region_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTaxPostcode($value) {
		$this->tax_postcode = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCode($value) {
		$this->code = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setRate($value) {
		$this->rate = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setZipIsRange($value) {
		$this->zip_is_range = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setZipFrom($value) {
		$this->zip_from = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setZipTo($value) {
		$this->zip_to = $value;
		return $this;
	}



}