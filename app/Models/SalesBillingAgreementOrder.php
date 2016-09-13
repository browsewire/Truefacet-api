<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SalesBillingAgreementOrder
 */
class SalesBillingAgreementOrder extends Model
{
    protected $table = 'sales_billing_agreement_order';

    public $timestamps = false;

    protected $fillable = [
        'agreement_id',
        'order_id'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getAgreementId() {
		return $this->agreement_id;
	}

	/**
	 * @return mixed
	 */
	public function getOrderId() {
		return $this->order_id;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setAgreementId($value) {
		$this->agreement_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setOrderId($value) {
		$this->order_id = $value;
		return $this;
	}



}