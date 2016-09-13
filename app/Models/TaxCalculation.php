<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class TaxCalculation
 */
class TaxCalculation extends Model
{
    protected $table = 'tax_calculation';

    protected $primaryKey = 'tax_calculation_id';

	public $timestamps = false;

    protected $fillable = [
        'tax_calculation_rate_id',
        'tax_calculation_rule_id',
        'customer_tax_class_id',
        'product_tax_class_id'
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
	public function getTaxCalculationRuleId() {
		return $this->tax_calculation_rule_id;
	}

	/**
	 * @return mixed
	 */
	public function getCustomerTaxClassId() {
		return $this->customer_tax_class_id;
	}

	/**
	 * @return mixed
	 */
	public function getProductTaxClassId() {
		return $this->product_tax_class_id;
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
	public function setTaxCalculationRuleId($value) {
		$this->tax_calculation_rule_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCustomerTaxClassId($value) {
		$this->customer_tax_class_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setProductTaxClassId($value) {
		$this->product_tax_class_id = $value;
		return $this;
	}



}