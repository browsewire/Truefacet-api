<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesruleCouponUsage
 */
class SalesruleCouponUsage extends Model
{
    protected $table = 'salesrule_coupon_usage';

    public $timestamps = false;

    protected $fillable = [
        'coupon_id',
        'customer_id',
        'times_used'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getCouponId() {
		return $this->coupon_id;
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
	public function setCouponId($value) {
		$this->coupon_id = $value;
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