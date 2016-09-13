<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class TaxCalculationRule
 */
class TaxCalculationRule extends Model
{
    protected $table = 'tax_calculation_rule';

    protected $primaryKey = 'tax_calculation_rule_id';

	public $timestamps = false;

    protected $fillable = [
        'code',
        'priority',
        'position',
        'calculate_subtotal'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getCode() {
		return $this->code;
	}

	/**
	 * @return mixed
	 */
	public function getPriority() {
		return $this->priority;
	}

	/**
	 * @return mixed
	 */
	public function getPosition() {
		return $this->position;
	}

	/**
	 * @return mixed
	 */
	public function getCalculateSubtotal() {
		return $this->calculate_subtotal;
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
	public function setPriority($value) {
		$this->priority = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPosition($value) {
		$this->position = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCalculateSubtotal($value) {
		$this->calculate_subtotal = $value;
		return $this;
	}



}