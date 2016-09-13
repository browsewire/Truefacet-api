<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CustomerpartnerEntityDatapayment
 */
class CustomerpartnerEntityDatapayment extends Model
{
    protected $table = 'customerpartner_entity_datapayment';

    protected $primaryKey = 'autoid';

	public $timestamps = false;

    protected $fillable = [
        'userid',
        'paymentsource'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getUserid() {
		return $this->userid;
	}

	/**
	 * @return mixed
	 */
	public function getPaymentsource() {
		return $this->paymentsource;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setUserid($value) {
		$this->userid = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setPaymentsource($value) {
		$this->paymentsource = $value;
		return $this;
	}



}