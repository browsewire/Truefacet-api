<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PaypalPaymentTransaction
 */
class PaypalPaymentTransaction extends Model
{
    protected $table = 'paypal_payment_transaction';

    protected $primaryKey = 'transaction_id';

	public $timestamps = true;

    protected $fillable = [
        'txn_id',
        'additional_information'
    ];

    protected $guarded = [];

    
	/**
	 * @return mixed
	 */
	public function getTxnId() {
		return $this->txn_id;
	}

	/**
	 * @return mixed
	 */
	public function getAdditionalInformation() {
		return $this->additional_information;
	}


    
	/**
	 * @param $value
	 * @return $this
	 */
	public function setTxnId($value) {
		$this->txn_id = $value;
		return $this;
	}

	/**
	 * @param $value
	 * @return $this
	 */
	public function setAdditionalInformation($value) {
		$this->additional_information = $value;
		return $this;
	}



}