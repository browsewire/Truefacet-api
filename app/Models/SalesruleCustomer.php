<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesruleCustomer
 */
class SalesruleCustomer extends Model
{
    protected $table = 'salesrule_customer';

    protected $primaryKey = 'rule_customer_id';

	public $timestamps = false;

    protected $fillable = [
        'rule_id',
        'customer_id',
        'times_used'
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
	public function getCustomerId() {
		return $this->customer_id;
	}

	/**
	 * @return mixed
	 */
	public function getTimesUsed() {
		return $this->times_used;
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
	public function setCustomerId($value) {
		$this->customer_id = $value;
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



}