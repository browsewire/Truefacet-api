<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesruleCoupon
 */
class SalesruleCoupon extends Model
{
    protected $table = 'salesrule_coupon';

    protected $primaryKey = 'coupon_id';

	public $timestamps = true;

    protected $fillable = [
        'rule_id',
        'code',
        'usage_limit',
        'usage_per_customer',
        'times_used',
        'expiration_date',
        'is_primary',
        'type'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getRuleId() {
		return $this->rule_id;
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
	public function getUsageLimit() {
		return $this->usage_limit;
	}

	/**
	 * @return mixed
	 */
	public function getUsagePerCustomer() {
		return $this->usage_per_customer;
	}

	/**
	 * @return mixed
	 */
	public function getTimesUsed() {
		return $this->times_used;
	}

	/**
	 * @return mixed
	 */
	public function getExpirationDate() {
		return $this->expiration_date;
	}

	/**
	 * @return mixed
	 */
	public function getIsPrimary() {
		return $this->is_primary;
	}

	/**
	 * @return mixed
	 */
	public function getType() {
		return $this->type;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setRuleId($value) {
		$this->rule_id = $value;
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
	public function setUsageLimit($value) {
		$this->usage_limit = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setUsagePerCustomer($value) {
		$this->usage_per_customer = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setTimesUsed($value) {
		$this->times_used = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setExpirationDate($value) {
		$this->expiration_date = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setIsPrimary($value) {
		$this->is_primary = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setType($value) {
		$this->type = $value;
		return $this;
	}



}