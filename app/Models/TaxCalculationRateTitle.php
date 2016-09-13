<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class TaxCalculationRateTitle
 */
class TaxCalculationRateTitle extends Model
{
    protected $table = 'tax_calculation_rate_title';

    protected $primaryKey = 'tax_calculation_rate_title_id';

	public $timestamps = false;

    protected $fillable = [
        'tax_calculation_rate_id',
        'store_id',
        'value'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getTaxCalculationRateId() {
		return $this->tax_calculation_rate_id;
	}

	/**
	 * @return mixed
	 */
	public function getStoreId() {
		return $this->store_id;
	}

	/**
	 * @return mixed
	 */
	public function getValue() {
		return $this->value;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setTaxCalculationRateId($value) {
		$this->tax_calculation_rate_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setStoreId($value) {
		$this->store_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setValue($value) {
		$this->value = $value;
		return $this;
	}



}