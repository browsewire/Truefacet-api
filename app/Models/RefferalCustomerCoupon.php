<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class RefferalCustomerCoupon
 */
class RefferalCustomerCoupon extends Model
{
    protected $table = 'refferal_customer_coupon';

    public $timestamps = false;

    protected $fillable = [
        'email',
        'coupon_code'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getEmail() {
		return $this->email;
	}

	/**
	 * @return mixed
	 */
	public function getCouponCode() {
		return $this->coupon_code;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setEmail($value) {
		$this->email = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setCouponCode($value) {
		$this->coupon_code = $value;
		return $this;
	}



}